<?php

namespace App\Controllers;

use App\Libraries\MidtransService;
use App\Libraries\WahaService;
use App\Models\NotificationModel;
use App\Models\ReservationModel;
use App\Models\TransactionModel;
use App\Models\UserModel;

class PaymentController extends BaseController
{
    private const FEE_PER_PERSON = 10000;

    protected ReservationModel $reservationModel;
    protected TransactionModel $transactionModel;
    protected MidtransService $midtrans;
    protected WahaService $waha;

    public function __construct()
    {
        $this->reservationModel = new ReservationModel();
        $this->transactionModel = new TransactionModel();
        $this->midtrans         = new MidtransService();
        $this->waha             = new WahaService();
    }

    public function checkout(int $reservationId)
    {
        $reservation = $this->reservationModel->find($reservationId);

        if (!$reservation || (int) $reservation['user_id'] !== (int) session()->get('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Reservasi tidak ditemukan');
        }

        $place = (new \App\Models\CulinaryPlaceModel())->find($reservation['culinary_place_id']);
        $amount = self::FEE_PER_PERSON * (int) $reservation['party_size'];

        // Reuse an existing pending transaction instead of stacking new ones
        // every time the user reloads the checkout page.
        $transaction = $this->transactionModel
            ->where('reservation_id', $reservationId)
            ->where('status', 'pending')
            ->orderBy('id', 'DESC')
            ->first();

        if (!$transaction) {
            $orderId = $this->transactionModel->generateOrderId();
            $transactionId = $this->transactionModel->insert([
                'order_id'       => $orderId,
                'reservation_id' => $reservationId,
                'amount'         => $amount,
                'status'         => 'pending',
            ], true);
            $transaction = $this->transactionModel->find($transactionId);
        }

        $user = (new UserModel())->find(session()->get('user_id'));

        $snap = $this->midtrans->createSnapToken($transaction['order_id'], (int) $amount, [
            'first_name' => $user['username'] ?? 'Guest',
            'email'      => $user['email'] ?? 'guest@example.com',
            'phone'      => $user['phone'] ?? '',
        ]);

        if ($snap) {
            $this->transactionModel->update($transaction['id'], ['snap_token' => $snap['token']]);
        }

        return view('payment/checkout', [
            'title'        => 'Checkout Reservasi',
            'reservation'  => $reservation,
            'place'        => $place,
            'transaction'  => $this->transactionModel->find($transaction['id']),
            'snap'         => $snap,
            'clientKey'    => env('midtrans.clientKey', ''),
            'isProduction' => (bool) env('midtrans.isProduction', false),
        ]);
    }

    /**
     * Server-to-server webhook from Midtrans. Public + CSRF-exempt (see
     * app/Config/Filters.php) - authenticity is verified via signature_key.
     */
    public function notification()
    {
        $payload = $this->request->getJSON(true);

        if (!$payload || empty($payload['order_id'])) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false, 'message' => 'Payload tidak valid']);
        }

        $valid = $this->midtrans->isValidSignature(
            $payload['order_id'],
            (string) ($payload['status_code'] ?? ''),
            (string) ($payload['gross_amount'] ?? ''),
            (string) ($payload['signature_key'] ?? '')
        );

        if (!$valid) {
            log_message('warning', 'Midtrans: signature tidak valid untuk order_id {oid}', ['oid' => $payload['order_id']]);
            return $this->response->setStatusCode(403)->setJSON(['status' => false, 'message' => 'Signature tidak valid']);
        }

        $transaction = $this->transactionModel->getByOrderId($payload['order_id']);

        if (!$transaction) {
            return $this->response->setStatusCode(404)->setJSON(['status' => false, 'message' => 'Transaksi tidak ditemukan']);
        }

        $newStatus = $this->midtrans->mapStatus($payload['transaction_status'] ?? '', $payload['fraud_status'] ?? null);

        $this->applyTransactionStatus($transaction, $newStatus, [
            'payment_type' => $payload['payment_type'] ?? $transaction['payment_type'],
            'raw_payload'  => json_encode($payload),
        ]);

        return $this->response->setJSON(['status' => true, 'message' => 'OK']);
    }

    /**
     * Applies a (possibly repeated) status update to a transaction +
     * its reservation, firing notifications only the first time it
     * transitions away from "pending" - both the Midtrans webhook and the
     * client-side status-check on /payment/finish call this, and either
     * one might arrive first (or, on localhost, the webhook never arrives
     * at all since Midtrans's servers can't reach it).
     */
    private function applyTransactionStatus(array $transaction, string $newStatus, array $extra = []): void
    {
        $wasPending = $transaction['status'] === 'pending';

        $this->transactionModel->update($transaction['id'], array_merge([
            'status'  => $newStatus,
            'paid_at' => $newStatus === 'success' ? date('Y-m-d H:i:s') : $transaction['paid_at'],
        ], $extra));

        if (!$wasPending) {
            return; // already processed by an earlier webhook/status-check call
        }

        $reservation = $this->reservationModel->find($transaction['reservation_id']);

        if (!$reservation) {
            return;
        }

        if ($newStatus === 'success') {
            $this->reservationModel->update($reservation['id'], ['status' => 'confirmed']);
            $this->notifyPaymentSuccess($reservation, $transaction);
        } elseif (in_array($newStatus, ['expired', 'cancelled', 'failed'], true)) {
            $this->reservationModel->update($reservation['id'], ['status' => 'cancelled']);
        }
    }

    private function notifyPaymentSuccess(array $reservation, array $transaction): void
    {
        $userModel  = new UserModel();
        $user       = $userModel->find($reservation['user_id']);
        $place      = (new \App\Models\CulinaryPlaceModel())->find($reservation['culinary_place_id']);
        $notifModel = new NotificationModel();
        $amountText = number_format((float) $transaction['amount'], 0, ',', '.');

        // 1. Notify the customer who paid.
        $notifModel->insert([
            'user_id' => $reservation['user_id'],
            'title'   => 'Pembayaran berhasil ✅',
            'message' => 'Reservasi ' . $reservation['reservation_code'] . ' di "' . esc($place['name'] ?? '-') . '" telah dikonfirmasi.',
            'type'    => 'success',
        ]);

        if ($user) {
            $this->waha->sendMessage(
                $user['phone'] ?? null,
                "✅ Pembayaran berhasil!\nReservasi {$reservation['reservation_code']} di \"{$place['name']}\" telah dikonfirmasi.\nTanggal: {$reservation['reservation_date']} {$reservation['reservation_time']}\nJumlah: Rp {$amountText}"
            );
        }

        // 2. Notify every admin too, so payments can be confirmed/tracked manually.
        foreach ($userModel->getAdmins() as $admin) {
            $notifModel->insert([
                'user_id' => $admin['id'],
                'title'   => 'Pembayaran masuk 💰',
                'message' => 'Reservasi ' . $reservation['reservation_code'] . ' di "' . esc($place['name'] ?? '-') . '" oleh ' . esc($user['username'] ?? '-') . ' sudah dibayar (Rp ' . $amountText . ').',
                'type'    => 'success',
            ]);

            $this->waha->sendMessage(
                $admin['phone'] ?? null,
                "💰 Pembayaran masuk!\nReservasi {$reservation['reservation_code']} di \"{$place['name']}\"\nPelanggan: " . ($user['username'] ?? '-') . "\nJumlah: Rp {$amountText}\nTanggal: {$reservation['reservation_date']} {$reservation['reservation_time']}"
            );
        }
    }

    public function finish()
    {
        $result = $this->syncStatusFromQuery();

        return $this->statusPage(
            'Pembayaran Selesai',
            $result ?? 'Terima kasih! Kami sedang memverifikasi status pembayaran Anda.'
        );
    }

    public function unfinish()
    {
        $this->syncStatusFromQuery();

        return $this->statusPage('Pembayaran Belum Selesai', 'Anda dapat melanjutkan pembayaran kapan saja dari halaman Riwayat Reservasi.');
    }

    public function error()
    {
        $this->syncStatusFromQuery();

        return $this->statusPage('Pembayaran Gagal', 'Terjadi kendala saat memproses pembayaran Anda. Silakan coba lagi.');
    }

    /**
     * Reads ?order_id= from the Snap redirect (see payment/checkout.php)
     * and asks Midtrans directly for that transaction's real status - the
     * webhook alone can't be trusted while the app runs on localhost.
     * Returns a human-readable status message, or null if there was
     * nothing to check.
     */
    private function syncStatusFromQuery(): ?string
    {
        $orderId = $this->request->getGet('order_id');

        if (!$orderId) {
            return null;
        }

        $transaction = $this->transactionModel->getByOrderId($orderId);

        if (!$transaction) {
            return null;
        }

        $status = $this->midtrans->getStatus($orderId);

        if (!$status) {
            return 'Belum bisa memverifikasi status ke Midtrans, cek lagi lewat Riwayat Pembayaran.';
        }

        $newStatus = $this->midtrans->mapStatus($status['transaction_status'] ?? '', $status['fraud_status'] ?? null);

        $this->applyTransactionStatus($transaction, $newStatus, [
            'payment_type' => $status['payment_type'] ?? $transaction['payment_type'],
            'raw_payload'  => json_encode($status),
        ]);

        return match ($newStatus) {
            'success'   => 'Pembayaran berhasil dikonfirmasi! Reservasi Anda sudah confirmed.',
            'pending'   => 'Pembayaran masih diproses. Halaman ini akan memperbarui status begitu selesai.',
            'expired'   => 'Pembayaran kedaluwarsa. Silakan buat reservasi ulang.',
            'cancelled' => 'Pembayaran dibatalkan.',
            default     => 'Pembayaran gagal diproses.',
        };
    }

    private function statusPage(string $title, string $message)
    {
        return view('payment/status', ['title' => $title, 'message' => $message]);
    }

    /**
     * "Riwayat Pembayaran" - list of the logged-in user's transactions.
     */
    public function history()
    {
        return view('payment/history', [
            'title'        => 'Riwayat Pembayaran',
            'transactions' => $this->transactionModel->getUserTransactions((int) session()->get('user_id')),
        ]);
    }
}

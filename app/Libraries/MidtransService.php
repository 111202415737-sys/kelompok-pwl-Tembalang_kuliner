<?php

namespace App\Libraries;

/**
 * Thin client for Midtrans Snap (sandbox or production, controlled by
 * midtrans.isProduction in .env). When midtrans.serverKey is empty (no
 * account configured yet), createSnapToken() returns null instead of
 * throwing, so the checkout page can show a friendly "not configured yet"
 * message instead of crashing.
 */
class MidtransService
{
    private string $serverKey;
    private bool $isProduction;

    public function __construct()
    {
        $this->serverKey    = (string) env('midtrans.serverKey', '');
        $this->isProduction = (bool) env('midtrans.isProduction', false);
    }

    public function isConfigured(): bool
    {
        return $this->serverKey !== '';
    }

    private function snapBaseUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/v1'
            : 'https://app.sandbox.midtrans.com/snap/v1';
    }

    private function coreApiBaseUrl(): string
    {
        return $this->isProduction
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /**
     * Asks Midtrans directly for a transaction's current status. Used as a
     * fallback right after the Snap popup closes, since Midtrans's webhook
     * can't reach an app running on localhost - the browser redirect can
     * still tell us the order_id, so we pull the authoritative status
     * ourselves instead of waiting for a callback that will never arrive.
     */
    public function getStatus(string $orderId): ?array
    {
        if (!$this->isConfigured()) {
            return null;
        }

        try {
            $client = \Config\Services::curlrequest(['timeout' => 10]);

            $response = $client->request('GET', $this->coreApiBaseUrl() . '/' . rawurlencode($orderId) . '/status', [
                'headers' => [
                    'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
                    'Accept'        => 'application/json',
                ],
                'http_errors' => false,
            ]);

            $body = json_decode($response->getBody(), true);

            if (empty($body['transaction_status'])) {
                log_message('warning', 'Midtrans: gagal mengambil status untuk {orderId}: {body}', ['orderId' => $orderId, 'body' => $response->getBody()]);
                return null;
            }

            return $body;
        } catch (\Throwable $e) {
            log_message('error', 'Midtrans: exception saat mengambil status untuk {orderId}: {msg}', ['orderId' => $orderId, 'msg' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Creates a Snap transaction and returns ['token' => ..., 'redirect_url' => ...],
     * or null if Midtrans isn't configured or the request failed.
     */
    public function createSnapToken(string $orderId, int $grossAmount, array $customerDetails = []): ?array
    {
        if (!$this->isConfigured()) {
            log_message('info', 'Midtrans: not configured (midtrans.serverKey kosong), tidak bisa membuat transaksi untuk {orderId}', ['orderId' => $orderId]);
            return null;
        }

        try {
            $client = \Config\Services::curlrequest(['timeout' => 10]);

            $response = $client->request('POST', $this->snapBaseUrl() . '/transactions', [
                'headers' => [
                    'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
                    'Content-Type'  => 'application/json',
                    'Accept'        => 'application/json',
                ],
                'json' => [
                    'transaction_details' => [
                        'order_id'     => $orderId,
                        'gross_amount' => $grossAmount,
                    ],
                    'customer_details' => $customerDetails,
                ],
                'http_errors' => false,
            ]);

            $body = json_decode($response->getBody(), true);

            if ($response->getStatusCode() !== 201 || empty($body['token'])) {
                log_message('warning', 'Midtrans: gagal membuat Snap token untuk {orderId}, HTTP {code}: {body}', [
                    'orderId' => $orderId,
                    'code'    => $response->getStatusCode(),
                    'body'    => $response->getBody(),
                ]);
                return null;
            }

            return ['token' => $body['token'], 'redirect_url' => $body['redirect_url'] ?? null];
        } catch (\Throwable $e) {
            log_message('error', 'Midtrans: exception saat membuat Snap token untuk {orderId}: {msg}', ['orderId' => $orderId, 'msg' => $e->getMessage()]);
            return null;
        }
    }

    public function isValidSignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        if (!$this->isConfigured()) {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

        return hash_equals($expected, $signatureKey);
    }

    /**
     * Maps a Midtrans `transaction_status` (+ optional fraud_status) to this
     * app's internal transactions.status enum.
     */
    public function mapStatus(string $transactionStatus, ?string $fraudStatus = null): string
    {
        return match ($transactionStatus) {
            'capture'    => $fraudStatus === 'challenge' ? 'pending' : 'success',
            'settlement' => 'success',
            'pending'    => 'pending',
            'deny'       => 'failed',
            'cancel'     => 'cancelled',
            'expire'     => 'expired',
            default      => 'failed',
        };
    }
}

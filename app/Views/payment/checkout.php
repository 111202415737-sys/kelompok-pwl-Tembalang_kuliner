<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="breadcrumb-custom">
    <a href="/reservations">Riwayat Reservasi</a> <span class="separator">/</span> Checkout
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-3">Checkout Reservasi</h4>

                <div class="border rounded-3 p-3 mb-4 bg-light">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Kode Reservasi</span>
                        <span class="fw-bold"><?= esc($reservation['reservation_code']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Tempat</span>
                        <span class="fw-bold"><?= esc($place['name'] ?? '-') ?></span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Tanggal</span>
                        <span><?= date('d M Y', strtotime($reservation['reservation_date'])) ?>, <?= substr($reservation['reservation_time'], 0, 5) ?></span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Jumlah Orang</span>
                        <span><?= (int) $reservation['party_size'] ?> orang</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total Biaya Booking</span>
                        <span class="text-primary">Rp <?= number_format((float) $transaction['amount'], 0, ',', '.') ?></span>
                    </div>
                </div>

                <?php if (!$snap): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        Pembayaran online belum dikonfigurasi oleh admin (Midtrans Sandbox key belum diisi di <code>.env</code>).
                        Reservasi Anda tetap tersimpan dengan status <strong>pending</strong> - silakan hubungi admin untuk konfirmasi manual.
                    </div>
                    <a href="/reservations" class="btn btn-light border w-100 rounded-pill">Kembali ke Riwayat Reservasi</a>
                <?php else: ?>
                    <button id="pay-button" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">
                        <i class="bi bi-credit-card me-1"></i> Bayar Sekarang
                    </button>
                    <p class="text-muted small text-center mt-3 mb-0">Dilayani oleh Midtrans <?= $isProduction ? '' : '(Sandbox)' ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if ($snap): ?>
<script src="<?= $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' ?>"
        data-client-key="<?= esc($clientKey) ?>"></script>
<script>
    document.getElementById('pay-button').addEventListener('click', function () {
        const orderId = <?= json_encode($transaction['order_id']) ?>;
        snap.pay(<?= json_encode($snap['token']) ?>, {
            onSuccess: function () { window.location.href = '/payment/finish?order_id=' + encodeURIComponent(orderId); },
            onPending: function () { window.location.href = '/payment/finish?order_id=' + encodeURIComponent(orderId); },
            onError: function () { window.location.href = '/payment/error?order_id=' + encodeURIComponent(orderId); },
            onClose: function () { window.location.href = '/payment/unfinish?order_id=' + encodeURIComponent(orderId); },
        });
    });
</script>
<?php endif; ?>

<?= $this->endSection() ?>

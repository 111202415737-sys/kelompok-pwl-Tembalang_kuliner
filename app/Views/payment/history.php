<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="breadcrumb-custom">
    <a href="/dashboard">Dashboard</a> <span class="separator">/</span> Riwayat Pembayaran
</div>

<div class="page-title mb-4">
    <h2 class="fw-bold"><i class="bi bi-receipt me-2 text-primary"></i>Riwayat Pembayaran</h2>
</div>

<div class="card shadow-sm border-0" style="border-radius: 15px;">
    <div class="card-body p-0">
        <?php if (empty($transactions)): ?>
            <div class="text-center py-5">
                <i class="bi bi-receipt-cutoff display-1 text-muted opacity-25"></i>
                <h5 class="mt-3 fw-bold text-muted">Belum ada transaksi.</h5>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="px-4 py-3">Order ID</th>
                            <th>Tempat</th>
                            <th>Jumlah</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th class="px-4">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $badges = ['pending' => 'warning', 'success' => 'success', 'expired' => 'secondary', 'cancelled' => 'danger', 'failed' => 'danger']; ?>
                        <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td class="px-4 small font-monospace"><?= esc($t['order_id']) ?></td>
                                <td><?= esc($t['place_name']) ?></td>
                                <td>Rp <?= number_format((float) $t['amount'], 0, ',', '.') ?></td>
                                <td class="small"><?= esc($t['payment_type'] ?? '-') ?></td>
                                <td>
                                    <span class="badge bg-<?= $badges[$t['status']] ?? 'secondary' ?>-subtle text-<?= $badges[$t['status']] ?? 'secondary' ?> border">
                                        <?= ucfirst($t['status']) ?>
                                    </span>
                                </td>
                                <td class="px-4 small"><?= date('d M Y H:i', strtotime($t['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="breadcrumb-custom">
    <a href="/dashboard">Dashboard</a> <span class="separator">/</span> Riwayat Reservasi
</div>

<div class="page-title mb-4">
    <h2 class="fw-bold"><i class="bi bi-calendar-check me-2 text-primary"></i>Riwayat Reservasi</h2>
</div>

<div class="card shadow-sm border-0" style="border-radius: 15px;">
    <div class="card-body p-0">
        <?php if (empty($reservations)): ?>
            <div class="text-center py-5">
                <i class="bi bi-calendar-x display-1 text-muted opacity-25"></i>
                <h5 class="mt-3 fw-bold text-muted">Belum ada reservasi.</h5>
                <a href="/browse" class="btn btn-primary rounded-pill px-4 mt-3">Jelajahi Kuliner</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th>Tempat</th>
                            <th>Tanggal &amp; Jam</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th class="px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $badges = ['pending' => 'warning', 'confirmed' => 'success', 'cancelled' => 'danger', 'completed' => 'secondary']; ?>
                        <?php foreach ($reservations as $r): ?>
                            <tr>
                                <td class="px-4 fw-bold small"><?= esc($r['reservation_code']) ?></td>
                                <td><a href="/detail/<?= $r['place_slug'] ?>" class="text-decoration-none"><?= esc($r['place_name']) ?></a></td>
                                <td class="small"><?= date('d M Y', strtotime($r['reservation_date'])) ?>, <?= substr($r['reservation_time'], 0, 5) ?></td>
                                <td><?= (int) $r['party_size'] ?> orang</td>
                                <td>
                                    <span class="badge bg-<?= $badges[$r['status']] ?? 'secondary' ?>-subtle text-<?= $badges[$r['status']] ?? 'secondary' ?> border">
                                        <?= ucfirst($r['status']) ?>
                                    </span>
                                </td>
                                <td class="px-4 text-end">
                                    <?php if ($r['status'] === 'pending'): ?>
                                        <a href="/payment/checkout/<?= $r['id'] ?>" class="btn btn-sm btn-primary rounded-pill px-3">Bayar</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

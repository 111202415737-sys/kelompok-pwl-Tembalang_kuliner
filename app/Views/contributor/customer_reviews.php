<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="breadcrumb-custom">
    <a href="/contributor/dashboard">Dashboard</a> <span class="separator">/</span> Ulasan Pelanggan
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title"><i class="bi bi-chat-left-text me-2 text-primary"></i>Ulasan Pelanggan di Toko Saya</h2>
        <p class="text-muted small mb-0">Apa yang dikatakan pengunjung tentang toko kuliner Anda.</p>
    </div>
    <a href="/contributor/dashboard" class="btn btn-outline-secondary btn-sm rounded-pill px-3 shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
    </a>
</div>

<div class="card shadow-sm border-0" style="border-radius: 15px;">
    <div class="card-body p-0">
        <?php if (empty($reviews)): ?>
            <div class="text-center py-5">
                <i class="bi bi-chat-square-dots display-1 text-muted opacity-25"></i>
                <h5 class="mt-3 fw-bold text-muted">Belum ada ulasan untuk toko Anda.</h5>
                <p class="text-muted small">Ulasan dari pengunjung umum akan muncul di sini secara otomatis.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="px-4 py-3">Toko</th>
                            <th>Pengunjung</th>
                            <th>Rating</th>
                            <th style="width: 40%;">Komentar Pelanggan</th>
                            <th class="px-4 py-3 text-end">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <?php foreach ($reviews as $r): ?>
                            <tr>
                                <td class="px-4 py-3 fw-bold text-dark"><?= esc($r['place_name']) ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-size: 0.75rem; font-weight: bold;">
                                            <?= strtoupper(substr($r['visitor_name'], 0, 1)) ?>
                                        </div>
                                        <span class="small"><?= esc($r['visitor_name']) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-warning-subtle text-warning border border-warning rounded-pill px-2">
                                        ⭐ <?= $r['rating'] ?>
                                    </span>
                                </td>
                                <td>
                                    <p class="small text-muted mb-0" style="font-style: italic;">"<?= esc($r['review_text']) ?>"</p>
                                </td>
                                <td class="px-4 py-3 text-end small text-muted">
                                    <?= date('d M Y', strtotime($r['created_at'])) ?>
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

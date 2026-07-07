<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<!-- Breadcrumbs -->
<div class="breadcrumb-custom">
    <a href="/">Beranda</a> <span class="separator">/</span> Dashboard Kontributor
</div>

<!-- Welcome Header -->
<div class="page-title mb-4">
    <h2 class="fw-bold">Selamat Datang, <?= esc(session()->get('username')) ?>! 👋</h2>
    <p class="text-muted fs-6 fw-normal">Kelola tempat kuliner Anda dan pantau ulasan dari pengunjung.</p>
</div>

<!-- Stat Cards (Professional Indigo Style) -->
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 py-3" style="border-radius: 15px;">
            <div class="card-body">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-inline-block mb-3">
                    <i class="bi bi-journal-plus fs-3"></i>
                </div>
                <h3 class="fw-bold mb-1"><?= $stats['total_contributions'] ?></h3>
                <p class="text-muted small mb-0">Total Kontribusi</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 py-3" style="border-radius: 15px;">
            <div class="card-body">
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle d-inline-block mb-3">
                    <i class="bi bi-check-circle fs-3"></i>
                </div>
                <h3 class="fw-bold mb-1"><?= $stats['approved_places'] ?></h3>
                <p class="text-muted small mb-0">Disetujui</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 py-3" style="border-radius: 15px;">
            <div class="card-body">
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle d-inline-block mb-3">
                    <i class="bi bi-hourglass-split fs-3"></i>
                </div>
                <h3 class="fw-bold mb-1"><?= $stats['pending_places'] ?></h3>
                <p class="text-muted small mb-0">Menunggu Moderasi</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100 py-3" style="border-radius: 15px;">
            <div class="card-body">
                <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle d-inline-block mb-3">
                    <i class="bi bi-chat-left-dots fs-3"></i>
                </div>
                <h3 class="fw-bold mb-1"><?= count($customerReviews ?? []) ?></h3>
                <p class="text-muted small mb-0">Ulasan Baru</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Kolom Kiri: Daftar Tempat Saya -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Tempat Kuliner Saya</h5>
                <a href="/contributor/places/add" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Baru
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="px-4 py-3">Nama Tempat</th>
                                <th class="py-3">Status</th>
                                <th class="py-3">Rating</th>
                                <th class="px-4 py-3 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php if (empty($myPlaces)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <p class="mb-0">Belum ada kontribusi tempat.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($myPlaces as $place): ?>
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="fw-bold text-dark"><?= esc($place['name']) ?></div>
                                            <div class="small text-muted"><?= date('d/m/Y', strtotime($place['created_at'])) ?></div>
                                        </td>
                                        <td class="py-3">
                                            <?php if ($place['status'] === 'approved'): ?>
                                                <span class="badge bg-success-subtle text-success border border-success px-2 py-1 rounded-pill small">Tayang</span>
                                            <?php elseif ($place['status'] === 'pending'): ?>
                                                <span class="badge bg-warning-subtle text-warning border border-warning px-2 py-1 rounded-pill small">Pending</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger-subtle text-danger border border-danger px-2 py-1 rounded-pill small"><?= ucfirst($place['status']) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-3 text-warning fw-bold small">⭐ <?= number_format($place['average_rating'], 1) ?></td>
                                        <td class="px-4 py-3 text-end">
                                            <div class="d-flex gap-2 justify-content-end">
                                                <a href="<?= base_url('contributor/places/edit/' . $place['id']) ?>" class="btn btn-sm btn-light border rounded-pill px-3">Edit</a>
                                                <?php if ($place['status'] === 'approved' && !$place['is_permanently_closed']): ?>
                                                    <form action="<?= base_url('places/report-closed/' . $place['id']) ?>" method="POST"
                                                          onsubmit="return confirm('Laporkan tempat ini tutup permanen ke admin?')">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Tutup Permanen</button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Kolom Kanan: Ulasan Masuk Terbaru -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Ulasan Masuk</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <?php if (empty($customerReviews)): ?>
                    <div class="text-center py-4">
                        <i class="bi bi-chat-left-quote text-muted opacity-25 display-6"></i>
                        <p class="text-muted small mt-2">Belum ada ulasan dari pelanggan.</p>
                    </div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach (array_slice($customerReviews, 0, 5) as $review): ?>
                            <li class="list-group-item px-0 py-3 border-0 border-bottom">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-dark small text-truncate" style="max-width: 150px;"><?= esc($review['visitor_name']) ?></span>
                                    <span class="text-warning small fw-bold">⭐ <?= $review['rating'] ?></span>
                                </div>
                                <p class="small text-muted mb-0 text-truncate">"<?= esc($review['review_text']) ?>"</p>
                                <div class="text-xs text-muted mt-1" style="font-size: 0.7rem;">di <?= esc($review['place_name']) ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="mt-3 text-center">
                        <a href="/contributor/customer-reviews" class="text-primary small fw-bold text-decoration-none">Lihat Semua Ulasan <i class="bi bi-arrow-right"></i></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

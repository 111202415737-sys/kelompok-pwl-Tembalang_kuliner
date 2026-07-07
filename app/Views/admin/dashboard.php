<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>

<div class="page-title mb-4">
    <h2 class="fw-bold">Dashboard Admin</h2>
    <p class="text-muted">Pantau data statistik dan moderasi sistem.</p>
</div>

<!-- Metrik Utama -->
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card text-center border-0 shadow-sm h-100 py-3" style="border-radius: 15px;">
            <div class="card-body">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-inline-block mb-3">
                    <i class="bi bi-people fs-3"></i>
                </div>
                <h3 class="fw-bold mb-1"><?= (int) $totalUsers ?></h3>
                <p class="text-muted small mb-0">Pengguna Aktif</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center border-0 shadow-sm h-100 py-3" style="border-radius: 15px;">
            <div class="card-body">
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle d-inline-block mb-3">
                    <i class="bi bi-shop fs-3"></i>
                </div>
                <h3 class="fw-bold mb-1"><?= (int) $totalPlaces ?></h3>
                <p class="text-muted small mb-0">Total Tempat</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center border-0 shadow-sm h-100 py-3" style="border-radius: 15px;">
            <div class="card-body">
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle d-inline-block mb-3">
                    <i class="bi bi-hourglass-split fs-3"></i>
                </div>
                <h3 class="fw-bold mb-1"><?= (int) $pendingPlaces ?></h3>
                <p class="text-muted small mb-2">Pending Submission</p>
                <a href="/admin/moderation" class="btn btn-sm btn-warning text-white rounded-pill px-3">Cek Antrian</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center border-0 shadow-sm h-100 py-3" style="border-radius: 15px;">
            <div class="card-body">
                <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle d-inline-block mb-3">
                    <i class="bi bi-chat-square-dots fs-3"></i>
                </div>
                <h3 class="fw-bold mb-1"><?= (int) $pendingReviews ?></h3>
                <p class="text-muted small mb-2">Total Review</p>
                <a href="/admin/reviews" class="btn btn-sm btn-info text-white rounded-pill px-3">Moderasi</a>
            </div>
        </div>
    </div>
</div>

<!-- Transaksi -->
<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 py-3" style="border-radius: 15px;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle">
                    <i class="bi bi-receipt-cutoff fs-3"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0"><?= (int) $totalTransactions ?></h3>
                    <p class="text-muted small mb-0">Transaksi Sukses</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 py-3" style="border-radius: 15px;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
                    <i class="bi bi-cash-stack fs-3"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">Rp <?= number_format((float) $totalRevenue, 0, ',', '.') ?></h3>
                    <p class="text-muted small mb-0">Total Pendapatan Booking</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-5">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-header bg-transparent border-0 pt-4 px-4 fw-bold">
                <i class="bi bi-pie-chart-fill me-2 text-primary"></i>Statistik Kategori
            </div>
            <div class="card-body p-4 text-center">
                <canvas id="categoryChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-header bg-transparent border-0 pt-4 px-4 fw-bold">
                <i class="bi bi-star-fill me-2 text-warning"></i>Rating Tertinggi
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php foreach ($topPlaces as $tp): ?>
                        <li class="list-group-item d-flex align-items-center gap-3 px-4 py-3 border-0 border-bottom">
                            <img src="<?= $tp['primary_photo'] ? base_url('uploads/places/' . $tp['primary_photo']) : base_url('assets/img/default-place.jpg') ?>"
                                 alt="<?= esc($tp['name']) ?>" class="rounded-3" style="width: 48px; height: 48px; object-fit: cover;">
                            <span class="fw-semibold small flex-grow-1"><?= esc($tp['name']) ?></span>
                            <span class="text-warning fw-bold small">⭐ <?= number_format($tp['average_rating'], 1) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row mb-5">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-header bg-transparent border-0 pt-4 px-4 fw-bold">
                <i class="bi bi-graph-up me-2 text-primary"></i>Grafik Bulanan - Registrasi User Baru
            </div>
            <div class="card-body p-4">
                <canvas id="monthlyChart" style="max-height: 280px;"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-header bg-transparent border-0 pt-4 px-4 fw-bold">
                <i class="bi bi-heart-fill me-2 text-danger"></i>Kuliner Terfavorit
            </div>
            <div class="card-body p-0">
                <?php if (empty($mostFavorited)): ?>
                    <p class="text-muted small text-center py-4 mb-0">Belum ada data favorit.</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($mostFavorited as $mf): ?>
                            <li class="list-group-item d-flex align-items-center gap-3 px-4 py-3 border-0 border-bottom">
                                <img src="<?= $mf['primary_photo'] ? base_url('uploads/places/' . $mf['primary_photo']) : base_url('assets/img/default-place.jpg') ?>"
                                     alt="<?= esc($mf['name']) ?>" class="rounded-3" style="width: 48px; height: 48px; object-fit: cover;">
                                <span class="fw-semibold small flex-grow-1"><?= esc($mf['name']) ?></span>
                                <span class="badge bg-danger-subtle text-danger border-0"><?= (int) $mf['total_favorites'] ?> ❤</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('categoryChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: [<?php foreach($categories as $c) echo "'" . esc($c['name']) . "',"; ?>],
            datasets: [{
                data: [<?php foreach($categories as $c) echo $placeModel->where('category_id', $c['id'])->countAllResults() . ","; ?>],
                backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#6b7280', '#06b6d4'],
                borderWidth: 0,
                hoverOffset: 15
            }]
        },
        options: {
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true } }
            }
        }
    });

    new Chart(document.getElementById('monthlyChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: <?= json_encode($monthlyRegistrations['labels']) ?>,
            datasets: [{
                label: 'User Baru',
                data: <?= json_encode($monthlyRegistrations['counts']) ?>,
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                fill: true,
                tension: 0.35,
                pointRadius: 4,
                pointBackgroundColor: '#4f46e5',
            }]
        },
        options: {
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
            plugins: { legend: { display: false } }
        }
    });
</script>

<?= $this->endSection() ?>

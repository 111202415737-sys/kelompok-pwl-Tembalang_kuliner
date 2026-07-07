<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="breadcrumb-custom">
    <a href="/dashboard">Dashboard</a> <span class="separator">/</span> Notifikasi
</div>

<div class="page-title mb-4">
    <h2 class="fw-bold"><i class="bi bi-bell me-2 text-primary"></i>Notifikasi</h2>
</div>

<div class="card shadow-sm border-0" style="border-radius: 15px;">
    <div class="card-body p-0">
        <?php if (empty($notifications)): ?>
            <div class="text-center py-5">
                <i class="bi bi-bell-slash display-1 text-muted opacity-25"></i>
                <h5 class="mt-3 fw-bold text-muted">Belum ada notifikasi.</h5>
            </div>
        <?php else: ?>
            <?php $icons = ['success' => 'check-circle-fill text-success', 'danger' => 'exclamation-triangle-fill text-danger', 'info' => 'info-circle-fill text-primary']; ?>
            <ul class="list-group list-group-flush">
                <?php foreach ($notifications as $n): ?>
                    <li class="list-group-item px-4 py-3 <?= !$n['is_read'] ? 'bg-light' : '' ?>">
                        <div class="d-flex gap-3">
                            <i class="bi bi-<?= $icons[$n['type']] ?? 'bell-fill text-secondary' ?> fs-4"></i>
                            <div class="flex-grow-1">
                                <div class="fw-bold small"><?= esc($n['title']) ?></div>
                                <div class="text-muted small"><?= esc($n['message']) ?></div>
                                <div class="text-muted" style="font-size: 0.7rem;"><?= date('d M Y H:i', strtotime($n['created_at'])) ?></div>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="px-4 py-3"><?= $pager->links() ?></div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

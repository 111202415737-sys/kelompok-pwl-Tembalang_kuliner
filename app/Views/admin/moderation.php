<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>

<div class="page-header mb-4">
    <h2 class="fw-bold">Antrian Moderasi</h2>
    <p class="text-muted">Tinjau dan setujui tempat kuliner yang didaftarkan oleh kontributor.</p>
</div>

<?php if (empty($places)): ?>
    <div class="card shadow-sm border-0">
        <div class="card-body text-center py-5">
            <i class="bi bi-check2-circle display-1 text-success opacity-25"></i>
            <h4 class="mt-3 text-muted">Antrian Bersih</h4>
            <p class="text-muted">Semua submission sudah dimoderasi.</p>
            <a href="/admin/dashboard" class="btn btn-primary btn-sm mt-2">Kembali ke Dashboard</a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($places as $p): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Pending</span>
                            <small class="text-muted"><?= date('d/m/Y', strtotime($p['created_at'])) ?></small>
                        </div>
                        <h5 class="fw-bold mb-1 text-dark"><?= esc($p['name']) ?></h5>
                        <div class="small text-primary mb-3">
                            <i class="bi bi-tag-fill me-1"></i><?= esc($p['category_name']) ?> 
                            <span class="text-muted ms-2"><i class="bi bi-person me-1"></i><?= esc($p['contributor_name']) ?></span>
                        </div>
                        
                        <p class="small text-muted mb-3">
                            <i class="bi bi-geo-alt-fill me-1"></i><?= esc(mb_strimwidth($p['address'], 0, 100, '...')) ?>
                        </p>
                        
                        <div class="border-top pt-3 mt-auto d-flex gap-2">
                            <form action="/admin/approve/<?= $p['id'] ?>" method="POST" class="flex-grow-1">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-success btn-sm w-100"><i class="bi bi-check-lg me-1"></i>Approve</button>
                            </form>
                            <form action="/admin/reject/<?= $p['id'] ?>" method="POST" class="flex-grow-1">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm w-100"><i class="bi bi-x-lg me-1"></i>Reject</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

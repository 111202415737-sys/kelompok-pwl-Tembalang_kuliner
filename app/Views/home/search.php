<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<h3>Hasil Pencarian untuk "<?= esc($keyword) ?>"</h3>
<p class="text-muted"><?= is_array($places) ? count($places) : 0 ?> hasil ditemukan</p>

<?php if (empty($places)): ?>
    <div class="alert alert-info">Tidak ada tempat ditemukan dengan kata kunci "<?= esc($keyword) ?>".</div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($places as $place): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-place h-100">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2"><?= esc($place['category_name']) ?></span>
                        <h5 class="card-title"><?= esc($place['name']) ?></h5>
                        <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> <?= esc(mb_strimwidth($place['address'], 0, 80, '...')) ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="rating-stars">
                                <i class="bi bi-star-fill"></i> <?= number_format((float) $place['average_rating'], 1) ?>
                            </span>
                            <a href="/detail/<?= esc($place['slug']) ?>" class="btn btn-sm btn-primary">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="mt-4"><?= $pager->links() ?? '' ?></div>
<?php endif; ?>

<?= $this->endSection() ?>

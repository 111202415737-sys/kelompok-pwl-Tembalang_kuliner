<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-5 text-center">
        <div class="card shadow-sm border-0 p-4" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-hourglass-split display-3 text-primary mb-3"></i>
                <h4 class="fw-bold"><?= esc($title) ?></h4>
                <p class="text-muted"><?= esc($message) ?></p>
                <a href="/reservations" class="btn btn-primary rounded-pill px-4 mt-2">Lihat Riwayat Reservasi</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

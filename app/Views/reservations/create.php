<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="breadcrumb-custom">
    <a href="/detail/<?= $place['slug'] ?>"><?= esc($place['name']) ?></a> <span class="separator">/</span> Reservasi
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1">Reservasi Tempat</h4>
                <p class="text-muted small mb-4"><?= esc($place['name']) ?> &middot; <?= esc($place['address']) ?></p>

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('reservations/store/' . $place['id']) ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Tanggal</label>
                            <input type="date" name="reservation_date" class="form-control" min="<?= date('Y-m-d') ?>" value="<?= old('reservation_date') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Jam</label>
                            <input type="time" name="reservation_time" class="form-control" value="<?= old('reservation_time', '19:00') ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Jumlah Orang</label>
                        <input type="number" name="party_size" class="form-control" min="1" max="50" value="<?= old('party_size', 2) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Catatan (opsional)</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Misal: dekat jendela, ada balita, dsb."><?= old('notes') ?></textarea>
                    </div>

                    <div class="alert alert-info small mb-4">
                        <i class="bi bi-info-circle me-1"></i> Biaya booking <strong>Rp 10.000 / orang</strong> akan ditagihkan setelah reservasi dibuat, untuk mengonfirmasi kehadiran Anda.
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">Buat Reservasi</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

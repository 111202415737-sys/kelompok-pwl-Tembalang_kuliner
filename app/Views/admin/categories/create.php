<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <a href="/admin/categories" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar</a>
    <h2 class="fw-bold text-dark"><i class="bi bi-plus-circle me-2 text-primary"></i> Tambah Kategori Baru</h2>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form action="/admin/categories/store" method="POST">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Kategori *</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Kafe, Warung Makan" value="<?= old('name') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Ikon (Bootstrap Icons class)</label>
                <input type="text" name="icon" class="form-control" placeholder="contoh: bi bi-cup-hot" value="<?= old('icon', 'bi bi-tag') ?>">
                <small class="text-muted">Lihat daftar ikon di <a href="https://icons.getbootstrap.com/" target="_blank">icons.getbootstrap.com</a></small>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3"><?= old('description') ?></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">Simpan Kategori</button>
                <a href="/admin/categories" class="btn btn-light border px-4">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

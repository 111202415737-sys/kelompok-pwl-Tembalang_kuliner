<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>

<h2 class="mb-4"><i class="bi bi-pencil"></i> Edit Kategori</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="/admin/categories/update/<?= $category['id'] ?>" method="POST">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Nama Kategori *</label>
                <input type="text" name="name" class="form-control" value="<?= old('name', $category['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Ikon (Bootstrap Icons class)</label>
                <input type="text" name="icon" class="form-control" value="<?= old('icon', $category['icon']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3"><?= old('description', $category['description']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="/admin/categories" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

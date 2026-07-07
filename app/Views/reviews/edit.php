<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="breadcrumb-custom">
    <a href="/contributor/reviews">Review Saya</a> <span class="separator">/</span> Edit
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title">Edit Review: <?= esc($place['name']) ?></h2>
</div>

<div class="card shadow-sm border-0" style="border-radius: 15px;">
    <div class="card-body p-4">
        <form action="<?= base_url('reviews/update/' . $review['id']) ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Rating</label>
                <select name="rating" class="form-select" required>
                    <?php for($i=5; $i>=1; $i--): ?>
                        <option value="<?= $i ?>" <?= $review['rating'] == $i ? 'selected' : '' ?>>
                            <?= str_repeat('⭐', $i) ?> (<?= $i ?>)
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Komentar Anda</label>
                <textarea name="review_text" rows="5" class="form-control" required minlength="10"><?= esc($review['review_text']) ?></textarea>
                <small class="text-muted">Minimal 10 karakter.</small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                <a href="<?= base_url('contributor/reviews') ?>" class="btn btn-light border rounded-pill px-4">Batal</a>
            </div>
        </form>
    </div>
</div>

<form action="<?= base_url('reviews/delete/' . $review['id']) ?>" method="POST" class="mt-3" onsubmit="return confirm('Yakin ingin menghapus review ini?')">
    <?= csrf_field() ?>
    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3"><i class="bi bi-trash me-1"></i> Hapus Review Ini</button>
</form>

<?= $this->endSection() ?>

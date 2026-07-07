<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Kelola Tags</h2>
</div>

<div class="row">
    <!-- Split Screen: Left Form -->
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Tambah Tag Baru</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <form action="/admin/tags/store" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted text-uppercase">Nama Tag</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Halal, WiFi" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold">Simpan Tag</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Split Screen: Right Table -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="px-4 py-3 rounded-top-start">Nama Tag</th>
                                <th class="py-3">Slug</th>
                                <th class="px-4 py-3 text-end rounded-top-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php foreach ($tags as $tag): ?>
                                <tr>
                                    <td class="px-4 py-3 fw-bold text-dark">
                                        <i class="bi bi-tag-fill text-muted me-2 small"></i><?= esc($tag['name']) ?>
                                    </td>
                                    <td class="py-3"><span class="badge bg-light text-secondary border px-2 py-1">#<?= esc($tag['slug']) ?></span></td>
                                    <td class="px-4 py-3 text-end">
                                        <form action="/admin/tags/delete/<?= $tag['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus tag ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-light border text-danger shadow-sm"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
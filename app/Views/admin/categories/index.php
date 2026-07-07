<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Kelola Kategori</h2>
</div>

<div class="row">
    <!-- Split Screen: Left Form -->
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Tambah Kategori Baru</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <form action="/admin/categories/store" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Nama Kategori</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Kafe, Warung" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Ikon Bootstrap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                            <input type="text" name="icon" class="form-control border-start-0" placeholder="bi bi-cup-hot" value="bi bi-tag">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted text-uppercase">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi singkat..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold">Simpan Kategori</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Split Screen: Right Table -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <form action="/admin/categories" method="GET" class="d-flex">
                    <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari kategori..." value="<?= esc($keyword ?? '') ?>">
                    <button type="submit" class="btn btn-sm btn-outline-primary ms-2"><i class="bi bi-search"></i></button>
                    <?php if (!empty($keyword)): ?>
                        <a href="/admin/categories" class="btn btn-sm btn-outline-secondary ms-2">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
            <div class="card-body p-0">
                <?php if (empty($categories)): ?>
                    <div class="text-center py-5">
                        <div class="bg-light rounded-circle d-inline-flex p-4 mb-3">
                            <i class="bi bi-folder-x fs-1 text-muted"></i>
                        </div>
                        <h5 class="fw-bold">Belum Ada Kategori</h5>
                        <p class="text-muted">Kategori yang Anda tambahkan akan muncul di sini.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small text-uppercase">
                                <tr>
                                    <th class="px-4 py-3 rounded-top-start">Kategori</th>
                                    <th class="py-3">Slug</th>
                                    <th class="py-3">Deskripsi</th>
                                    <th class="px-4 py-3 text-end rounded-top-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                <?php foreach ($categories as $c): ?>
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary bg-opacity-10 text-primary p-2 rounded me-3">
                                                    <i class="<?= esc($c['icon'] ?? 'bi bi-tag') ?> fs-5"></i>
                                                </div>
                                                <span class="fw-bold text-dark"><?= esc($c['name']) ?></span>
                                            </div>
                                        </td>
                                        <td class="py-3"><span class="badge bg-light text-secondary border px-2 py-1">/<?= esc($c['slug']) ?></span></td>
                                        <td class="py-3 text-muted small" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            <?= esc($c['description'] ?? '-') ?>
                                        </td>
                                        <td class="px-4 py-3 text-end">
                                            <div class="btn-group shadow-sm">
                                                <a href="/admin/categories/edit/<?= $c['id'] ?>" class="btn btn-sm btn-light border text-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                                <form action="/admin/categories/delete/<?= $c['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="px-4 py-3">
                        <?= $pager->links() ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
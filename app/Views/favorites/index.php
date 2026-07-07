<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="breadcrumb-custom">
    <a href="/dashboard">Dashboard</a> <span class="separator">/</span> Favorit Saya
</div>

<div class="page-title mb-4">
    <h2 class="fw-bold"><i class="bi bi-heart-fill me-2 text-danger"></i>Tempat Favorit Saya</h2>
    <p class="text-muted">Kelola daftar kuliner yang Anda sukai di Tembalang.</p>
</div>

<div class="card shadow-sm border-0" style="border-radius: 15px;">
    <div class="card-body p-0">
        <?php if (empty($favorites)): ?>
            <div class="text-center py-5">
                <i class="bi bi-heart display-1 text-muted opacity-25"></i>
                <h5 class="mt-3 fw-bold text-muted">Belum ada tempat favorit.</h5>
                <a href="/browse" class="btn btn-primary rounded-pill px-4 mt-3 shadow-sm">Jelajahi Kuliner</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="px-4 py-3">Nama Tempat</th>
                            <th>Kategori</th>
                            <th>Alamat</th>
                            <th>Rating</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <?php foreach ($favorites as $f): ?>
                            <tr>
                                <td class="px-4 py-3 fw-bold text-dark"><?= esc($f['name']) ?></td>
                                <td><span class="badge bg-light text-primary border-0 rounded-pill"><?= esc($f['category_name']) ?></span></td>
                                <td class="small text-muted"><?= esc(mb_strimwidth($f['address'], 0, 50, '...')) ?></td>
                                <td class="text-warning fw-bold">⭐ <?= number_format($f['average_rating'], 1) ?></td>
                                <td class="px-4 py-3 text-end">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a href="/detail/<?= $f['slug'] ?>" class="btn btn-sm btn-light border rounded-pill px-3">Lihat</a>
                                        <form action="<?= base_url('favorites/toggle/' . $f['place_id']) ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus dari favorit?')">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

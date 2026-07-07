<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold">Kelola Tempat Kuliner</h2>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <a href="/admin/places/create" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Tempat
        </a>
    </div>
</div>

<!-- Tabs/Filters -->
<div class="d-flex gap-2 mb-3">
    <a href="/admin/places" class="btn btn-sm rounded-pill <?= $status === 'all' ? 'btn-dark' : 'btn-outline-secondary bg-white' ?> px-3 fw-semibold">Semua</a>
    <a href="/admin/places?status=pending" class="btn btn-sm rounded-pill <?= $status === 'pending' ? 'btn-warning text-dark' : 'btn-outline-secondary bg-white' ?> px-3 fw-semibold">Pending Moderasi</a>
    <a href="/admin/places?status=approved" class="btn btn-sm rounded-pill <?= $status === 'approved' ? 'btn-success text-white' : 'btn-outline-secondary bg-white' ?> px-3 fw-semibold">Approved</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="px-4 py-3 rounded-top-start">Nama & Kontributor</th>
                        <th class="py-3">Kategori</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Rating</th>
                        <th class="px-4 py-3 text-end rounded-top-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if (empty($places)): ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">Tidak ada data tempat.</td></tr>
                    <?php else: ?>
                        <?php foreach ($places as $p): ?>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-bold text-dark fs-6"><?= esc($p['name']) ?></div>
                                    <div class="small text-muted d-flex align-items-center mt-1">
                                        <i class="bi bi-person-circle me-1"></i> <?= esc($p['contributor_name']) ?>
                                    </div>
                                </td>
                                <td class="py-3"><span class="badge bg-light text-dark border px-2 py-1"><?= esc($p['category_name']) ?></span></td>
                                <td class="py-3">
                                    <?php $badge = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'][$p['status']] ?? 'secondary'; ?>
                                    <span class="badge bg-<?= $badge ?>-subtle text-<?= $badge ?> border border-<?= $badge ?> px-2 py-1 rounded-pill">
                                        <?= ucfirst($p['status']) ?>
                                    </span>
                                </td>
                                <td class="py-3 text-warning fw-bold">⭐ <?= number_format((float) $p['average_rating'], 1) ?></td>
                                <td class="px-4 py-3 text-end">
                                    <div class="btn-group shadow-sm">
                                        <?php if ($p['status'] !== 'approved'): ?>
                                            <form action="/admin/approve/<?= $p['id'] ?>" method="POST" class="d-inline">
                                                <?= csrf_field() ?>
                                                <button class="btn btn-sm btn-light border text-success" title="Approve"><i class="bi bi-check-lg fw-bold"></i></button>
                                            </form>
                                        <?php endif; ?>
                                        <a href="/admin/places/edit/<?= $p['id'] ?>" class="btn btn-sm btn-light border text-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                        <form action="/admin/places/delete/<?= $p['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                                            <?= csrf_field() ?>
                                            <button class="btn btn-sm btn-light border text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 px-2 d-flex justify-content-center">
    <?= $pager->links() ?? '' ?>
</div>

<?= $this->endSection() ?>
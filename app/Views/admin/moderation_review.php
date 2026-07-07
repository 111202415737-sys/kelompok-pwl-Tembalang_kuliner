<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-chat-left-text me-2 text-primary"></i>Daftar Semua Ulasan</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3">Tempat Kuliner</th>
                                <th>Reviewer</th>
                                <th>Komentar</th>
                                <th class="text-center">Rating</th>
                                <th class="px-4 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($reviews)): ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada ulasan pengguna.</td></tr>
                            <?php else: ?>
                                <?php foreach ($reviews as $r): ?>
                                    <tr>
                                        <td class="px-4 fw-bold"><?= esc($r['place_name']) ?></td>
                                        <td><span class="badge bg-light text-dark border"><i class="bi bi-person me-1"></i><?= esc($r['reviewer_name']) ?></span></td>
                                        <td class="small text-muted" style="max-width: 300px;">
                                            <?= esc($r['review_text']) ?>
                                            <?php if (!empty($r['admin_reply'])): ?>
                                                <div class="mt-2 p-2 bg-light rounded-3 border-start border-primary border-3">
                                                    <small class="text-primary fw-bold"><i class="bi bi-reply-fill me-1"></i>Balasan Admin:</small>
                                                    <div class="small text-dark"><?= esc($r['admin_reply']) ?></div>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center"><span class="text-warning fw-bold">⭐ <?= $r['rating'] ?></span></td>
                                        <td class="px-4 text-end">
                                            <div class="d-flex flex-column gap-1 align-items-end">
                                                <button type="button" class="btn btn-sm btn-outline-primary border-0" data-bs-toggle="collapse" data-bs-target="#replyForm<?= $r['id'] ?>">
                                                    <i class="bi bi-reply"></i> Balas
                                                </button>
                                                <form action="<?= base_url('admin/reviews/delete/' . $r['id']) ?>" method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus review ini secara permanen?')">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                            <div class="collapse mt-2 text-start" id="replyForm<?= $r['id'] ?>">
                                                <form action="<?= base_url('admin/reviews/reply/' . $r['id']) ?>" method="POST">
                                                    <?= csrf_field() ?>
                                                    <textarea name="reply" class="form-control form-control-sm mb-2" rows="2" placeholder="Tulis balasan..." required><?= esc($r['admin_reply'] ?? '') ?></textarea>
                                                    <button type="submit" class="btn btn-sm btn-primary w-100">Kirim Balasan</button>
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
    </div>
</div>

<?= $this->endSection() ?>

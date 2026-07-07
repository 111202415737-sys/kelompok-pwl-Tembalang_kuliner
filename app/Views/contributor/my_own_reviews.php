<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<div class="breadcrumb-custom">
    <a href="/dashboard">Dashboard</a> <span class="separator">/</span> Review Saya
</div>

<div class="page-title mb-4">
    <h2 class="fw-bold"><i class="bi bi-chat-left-text me-2 text-primary"></i>Riwayat Review Saya</h2>
    <p class="text-muted">Review yang telah Anda tulis untuk tempat kuliner.</p>
</div>

<div class="card shadow-sm border-0" style="border-radius: 15px;">
    <div class="card-body p-0">
        <?php if (empty($reviews)): ?>
            <div class="text-center py-5">
                <i class="bi bi-chat-square-text display-1 text-muted opacity-25"></i>
                <h5 class="mt-3 fw-bold text-muted">Anda belum pernah menulis review.</h5>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="px-4 py-3">Tempat</th>
                            <th>Rating</th>
                            <th style="width: 40%;">Komentar</th>
                            <th>Dibuat</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <?php foreach ($reviews as $r): ?>
                            <?php 
                                $created = strtotime($r['created_at']);
                                $now = time();
                                $diff = $now - $created;
                                $canEdit = $diff < 86400; // 24 jam dalam detik
                                $remaining = 24 - floor($diff / 3600);
                            ?>
                            <tr>
                                <td class="px-4 py-3 fw-bold text-dark"><?= esc($r['place_name']) ?></td>
                                <td><span class="text-warning fw-bold">⭐ <?= $r['rating'] ?></span></td>
                                <td><p class="small text-muted mb-0" style="font-style: italic;">"<?= esc($r['review_text']) ?>"</p></td>
                                <td class="small text-muted"><?= date('d M Y, H:i', $created) ?></td>
                                <td class="px-4 py-3 text-end">
                                    <?php if ($canEdit): ?>
                                        <a href="<?= base_url('reviews/edit/' . $r['id']) ?>" class="btn btn-sm btn-warning rounded-pill px-3 shadow-sm fw-bold">
                                            <i class="bi bi-pencil me-1"></i> Edit Review
                                        </a>
                                        <div class="text-muted mt-1" style="font-size: 0.65rem;">Sisa <?= $remaining ?> jam</div>
                                    <?php else: ?>
                                        <span class="badge bg-light text-secondary border-0 rounded-pill px-3">
                                            <i class="bi bi-lock-fill me-1"></i> Waktu Edit Habis
                                        </span>
                                    <?php endif; ?>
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

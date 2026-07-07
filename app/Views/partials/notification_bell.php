<?php if (!empty($notifBell)): ?>
<div class="dropdown">
    <button type="button" class="theme-toggle position-relative" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi">
        <i class="bi bi-bell-fill"></i>
        <?php if ($notifBell['unread'] > 0): ?>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                <?= $notifBell['unread'] > 9 ? '9+' : $notifBell['unread'] ?>
            </span>
        <?php endif; ?>
    </button>
    <div class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 p-2" style="width: 320px; max-height: 420px; overflow-y: auto;">
        <div class="d-flex justify-content-between align-items-center px-2 pb-2 mb-1 border-bottom">
            <span class="fw-bold small">Notifikasi</span>
            <a href="/notifications" class="small text-decoration-none">Lihat semua</a>
        </div>
        <?php if (empty($notifBell['items'])): ?>
            <p class="text-muted small text-center py-4 mb-0">Tidak ada notifikasi.</p>
        <?php else: ?>
            <?php foreach ($notifBell['items'] as $n): ?>
                <a href="/notifications" class="dropdown-item small py-2 rounded-2 <?= !$n['is_read'] ? 'fw-bold' : '' ?>">
                    <?= esc($n['title']) ?>
                    <div class="text-muted fw-normal" style="font-size: 0.72rem; white-space: normal;">
                        <?= esc(mb_strimwidth($n['message'], 0, 60, '...')) ?>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

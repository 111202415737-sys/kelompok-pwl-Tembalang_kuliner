<!DOCTYPE html>
<html lang="id">
<head>
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Tembalang Kuliner') ?></title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --navy-dark: #1e3a8a;
            --primary-indigo: #4f46e5;
            --soft-bg: #f8fafc;
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--soft-bg); color: #1e293b; }
        
        .navbar-user {
            background: #fff;
            height: 75px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        
        .nav-brand-text { font-weight: 800; letter-spacing: -1px; color: var(--navy-dark); font-size: 1.5rem; }
        
        .main-content { min-height: calc(100vh - 150px); padding: 0; }
        
        .footer-simple { background: #fff; border-top: 1px solid #e2e8f0; padding: 2rem 0; margin-top: 4rem; }
        
        /* Utility */
        .rounded-20 { border-radius: 20px; }
        .shadow-soft { box-shadow: 0 10px 30px rgba(0,0,0,0.04); }
        .btn-navy { background: var(--navy-dark); color: white; border: none; }
        .btn-navy:hover { background: #172554; color: white; }

        .theme-toggle {
            border: 1px solid #e2e8f0;
            background: transparent;
            width: 38px; height: 38px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #1e293b;
            transition: 0.2s;
        }
        .theme-toggle:hover { background: #f1f5f9; }

        [data-bs-theme="dark"] { --soft-bg: #0f1420; }
        [data-bs-theme="dark"] body { color: #e5e7eb; }
        [data-bs-theme="dark"] .navbar-user,
        [data-bs-theme="dark"] .footer-simple { background: #161b28; border-color: #1f2937; }
        [data-bs-theme="dark"] .nav-brand-text,
        [data-bs-theme="dark"] .text-dark { color: #e5e7eb !important; }
        [data-bs-theme="dark"] .theme-toggle { border-color: #374151; color: #e5e7eb; }
        [data-bs-theme="dark"] .theme-toggle:hover { background: #1f2937; }
        [data-bs-theme="dark"] .section-card,
        [data-bs-theme="dark"] .review-card,
        [data-bs-theme="dark"] .card { background: #161b28; color: #e5e7eb; }
        [data-bs-theme="dark"] .bg-light { background-color: #1f2937 !important; color: #e5e7eb; }
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select { background-color: #1f2937; color: #e5e7eb; border-color: #374151; }
    </style>
</head>
<body>

<?php
$notifBell = null;
if (session()->has('user_id')) {
    $notifModel = new \App\Models\NotificationModel();
    $notifBell  = [
        'unread' => $notifModel->getUnreadCount(session()->get('user_id')),
        'items'  => $notifModel->getLatest(session()->get('user_id'), 6),
    ];
}
$this->setVar('notifBell', $notifBell);
?>


<!-- Navbar Tanpa Sidebar -->
<nav class="navbar navbar-expand-lg navbar-user">
    <div class="container">
        <a class="navbar-brand nav-brand-text" href="/">
            <i class="bi bi-geo-alt-fill text-primary me-2"></i>TEMBALANG KULINER
        </a>
        
        <div class="d-flex align-items-center gap-3">
            <a href="/browse" class="text-decoration-none text-dark fw-bold small d-none d-md-block me-3">Jelajah</a>
            <button type="button" id="themeToggle" class="theme-toggle" title="Ganti tema">
                <i class="bi bi-moon-stars-fill"></i>
            </button>
            <?= $this->include('partials/notification_bell') ?>
            <?php if (session()->has('user_id')): ?>
                <div class="dropdown">
                    <a href="#" class="dropdown-toggle text-decoration-none text-dark fw-bold" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i> <?= esc(session()->get('username')) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-3">
                        <li><a class="dropdown-item small" href="/dashboard"><i class="bi bi-grid-1x2 me-2"></i>Dashboard</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item small text-danger" href="/logout"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="/login" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Login</a>
                <a href="/register" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-bold">Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Area Konten Plong -->
<div class="main-content">
    <?= $this->renderSection('content') ?>
</div>

<footer class="footer-simple text-center">
    <div class="container">
        <p class="text-muted small mb-0">&copy; <?= date('Y') ?> Tembalang Kuliner - Katalog Visual Terpercaya</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/app-ui.js') ?>"></script>
<?php if (session()->getFlashdata('success')): ?>
    <script>Toast.fire({ icon: 'success', title: <?= json_encode(session()->getFlashdata('success')) ?> });</script>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <script>Toast.fire({ icon: 'error', title: <?= json_encode(session()->getFlashdata('error')) ?> });</script>
<?php endif; ?>
</body>
</html>

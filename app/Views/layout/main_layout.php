<!DOCTYPE html>
<html lang="id">
<head>
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard') ?> - Tembalang Kuliner</title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #4f46e5;
            --navy-dark: #111827;
            --bg-color: #f3f4f6;
            --card-radius: 12px;
        }
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-color); 
            color: #1f2937;
            overflow-x: hidden;
        }
        
        /* Sidebar Logic */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--navy-dark);
            color: #d1d5db;
            z-index: 1040;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand { 
            padding: 1.5rem; 
            font-size: 1.25rem;
            font-weight: 700; 
            color: #fff;
            border-bottom: 1px solid #374151;
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        
        /* Content Wrapper Control */
        #main-wrapper { 
            margin-left: var(--sidebar-width); 
            min-height: 100vh; 
            display: flex; 
            flex-direction: column;
            transition: margin-left 0.3s;
        }
        
        /* FULL WIDTH CLASS */
        body.no-sidebar #sidebar { left: calc(-1 * var(--sidebar-width)); }
        body.no-sidebar #main-wrapper { margin-left: 0; }

        .top-navbar {
            background: #fff;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            z-index: 1030;
            position: sticky;
            top: 0;
        }

        .content-area { padding: 2rem; flex-grow: 1; }
        .card { border: none; border-radius: var(--card-radius); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }

        .theme-toggle {
            border: 1px solid #e5e7eb;
            background: transparent;
            width: 38px; height: 38px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #374151;
            transition: 0.2s;
        }
        .theme-toggle:hover { background: #f3f4f6; }

        [data-bs-theme="dark"] { --bg-color: #0f1420; }
        [data-bs-theme="dark"] body { color: #e5e7eb; }
        [data-bs-theme="dark"] .top-navbar { background: #161b28; }
        [data-bs-theme="dark"] .top-navbar .fw-bold,
        [data-bs-theme="dark"] .text-dark { color: #e5e7eb !important; }
        [data-bs-theme="dark"] .theme-toggle { border-color: #374151; color: #e5e7eb; }
        [data-bs-theme="dark"] .theme-toggle:hover { background: #1f2937; }
        [data-bs-theme="dark"] .card { background: #161b28; color: #e5e7eb; }
        [data-bs-theme="dark"] .bg-light { background-color: #1f2937 !important; color: #e5e7eb; }
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select { background-color: #1f2937; color: #e5e7eb; border-color: #374151; }
        [data-bs-theme="dark"] .table-hover tbody tr:hover { background-color: #1f2937; }
    </style>
</head>
<body class="<?= (isset($hideSidebar) && $hideSidebar === true) ? 'no-sidebar' : '' ?>">

<?php
$role = session()->get('role') ?? 'pengunjung';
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

<!-- Sidebar -->
<div id="sidebar">
    <a href="/" class="sidebar-brand"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Tembalang Kuliner</a>
    <div class="p-3">
        <?php if ($role === 'admin'): ?>
            <a href="/admin/dashboard" class="btn btn-outline-light w-100 mb-2">Admin Panel</a>
        <?php elseif ($role === 'contributor'): ?>
            <a href="/contributor/dashboard" class="btn btn-outline-light w-100 mb-2">Dashboard Saya</a>
        <?php endif; ?>
        <a href="/" class="btn btn-primary w-100">Beranda</a>

        <?php if (session()->has('user_id')): ?>
            <hr class="border-secondary my-3">
            <a href="/favorites" class="btn btn-sm btn-outline-light w-100 mb-2 text-start"><i class="bi bi-heart me-2"></i>Favorit</a>
            <a href="/contributor/reviews" class="btn btn-sm btn-outline-light w-100 mb-2 text-start"><i class="bi bi-star me-2"></i>Review Saya</a>
            <a href="/reservations" class="btn btn-sm btn-outline-light w-100 mb-2 text-start"><i class="bi bi-calendar-check me-2"></i>Riwayat Reservasi</a>
            <a href="/payment/history" class="btn btn-sm btn-outline-light w-100 text-start"><i class="bi bi-receipt me-2"></i>Riwayat Pembayaran</a>
        <?php endif; ?>
    </div>
</div>

<div id="main-wrapper">
    <header class="top-navbar">
        <div class="fw-bold fs-5 text-dark">TEMBALANG KULINER</div>
        <div class="d-flex align-items-center gap-3">
            <button type="button" id="themeToggle" class="theme-toggle" title="Ganti tema">
                <i class="bi bi-moon-stars-fill"></i>
            </button>
            <?= $this->include('partials/notification_bell') ?>
            <?php if (session()->has('user_id')): ?>
                <span class="small text-muted d-none d-md-inline"><?= esc(session()->get('username')) ?></span>
                <a href="/logout" class="btn btn-sm btn-outline-danger px-3">Keluar</a>
            <?php else: ?>
                <a href="/login" class="btn btn-sm btn-primary px-4 rounded-pill">Login</a>
            <?php endif; ?>
        </div>
    </header>

    <main class="content-area">
        <?= $this->renderSection('content') ?>
    </main>
</div>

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

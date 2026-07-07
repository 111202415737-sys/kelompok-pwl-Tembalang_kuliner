<!DOCTYPE html>
<html lang="id">
<head>
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin Panel') ?> - Tembalang Kuliner</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #4f46e5;
            --bg-color: #f3f4f6;
            --card-radius: 12px;
        }
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-color); 
            color: #1f2937;
            overflow-x: hidden;
        }
        
        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #111827;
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
        .sidebar-brand i { color: var(--primary-color); margin-right: 10px; font-size: 1.5rem; }
        
        .sidebar-nav { flex-grow: 1; overflow-y: auto; padding: 1rem 0; }
        .nav-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6b7280;
            margin: 1.5rem 1.5rem 0.5rem;
            font-weight: 600;
        }
        .nav-link-custom {
            padding: 0.75rem 1.5rem;
            color: #9ca3af;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
            font-weight: 500;
        }
        .nav-link-custom:hover { 
            color: #fff; 
            background: rgba(255,255,255,0.05); 
        }
        .nav-link-custom.active { 
            color: #fff; 
            background: rgba(79, 70, 229, 0.15);
            border-left-color: var(--primary-color);
        }
        .nav-link-custom i { font-size: 1.2rem; margin-right: 12px; width: 24px; text-align: center; }

        /* Main Content */
        #main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Top Navbar */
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
        .user-dropdown-toggle {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #374151;
            font-weight: 600;
            font-size: 0.95rem;
        }
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 10px;
        }

        /* Content Area */
        .content-area {
            padding: 2rem;
            flex-grow: 1;
        }
        
        .card {
            border: none;
            border-radius: var(--card-radius);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            margin-bottom: 1.5rem;
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid #f3f4f6;
            padding: 1.25rem 1.5rem;
        }
        .card-body { padding: 1.5rem; }
        
        .page-title { font-weight: 700; color: #111827; font-size: 1.75rem; margin-bottom: 0; letter-spacing: -0.025em; }
        
        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
        .btn-primary:hover { background-color: #4338ca; border-color: #4338ca; }
        
        .table-hover tbody tr:hover { background-color: #f9fafb; cursor: pointer; }
        
        /* Breadcrumbs */
        .breadcrumb-custom {
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            color: #6b7280;
            font-weight: 500;
        }
        .breadcrumb-custom a { color: var(--primary-color); text-decoration: none; }
        .breadcrumb-custom a:hover { text-decoration: underline; }
        .breadcrumb-custom .separator { margin: 0 0.5rem; color: #9ca3af; }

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

        [data-bs-theme="dark"] {
            --bg-color: #0f1420;
        }
        [data-bs-theme="dark"] body { color: #e5e7eb; }
        [data-bs-theme="dark"] .top-navbar { background: #161b28; box-shadow: 0 1px 2px rgba(0,0,0,0.3); }
        [data-bs-theme="dark"] .top-navbar a.text-dark,
        [data-bs-theme="dark"] .top-navbar .fw-bold { color: #e5e7eb !important; }
        [data-bs-theme="dark"] .theme-toggle { border-color: #374151; color: #e5e7eb; }
        [data-bs-theme="dark"] .theme-toggle:hover { background: #1f2937; }
        [data-bs-theme="dark"] .card { background: #161b28; color: #e5e7eb; }
        [data-bs-theme="dark"] .card-header { border-bottom-color: #1f2937; }
        [data-bs-theme="dark"] .page-title { color: #f3f4f6; }
        [data-bs-theme="dark"] .breadcrumb-custom { color: #9ca3af; }
        [data-bs-theme="dark"] .table-hover tbody tr:hover { background-color: #1f2937; }
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select { background-color: #1f2937; color: #e5e7eb; border-color: #374151; }
        [data-bs-theme="dark"] .bg-light { background-color: #1f2937 !important; color: #e5e7eb; }
        [data-bs-theme="dark"] .text-dark { color: #e5e7eb !important; }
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

<!-- Sidebar -->
<div id="sidebar">
    <a href="/admin/dashboard" class="sidebar-brand">
        <i class="bi bi-shield-lock-fill"></i> Admin Panel
    </a>
    
    <div class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>
        <a href="/admin/dashboard" class="nav-link-custom <?= url_is('admin/dashboard') ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="/admin/places" class="nav-link-custom <?= url_is('admin/places*') ? 'active' : '' ?>">
            <i class="bi bi-shop"></i> Kelola Tempat
        </a>
        
        <div class="nav-label">Metadata</div>
        <a href="/admin/categories" class="nav-link-custom <?= url_is('admin/categories*') ? 'active' : '' ?>">
            <i class="bi bi-tags"></i> Kelola Kategori
        </a>
        <a href="/admin/tags" class="nav-link-custom <?= url_is('admin/tags*') ? 'active' : '' ?>">
            <i class="bi bi-hash"></i> Kelola Tags
        </a>
        
        <div class="nav-label">Moderasi</div>
        <a href="/admin/moderation" class="nav-link-custom <?= url_is('admin/moderation*') ? 'active' : '' ?>">
            <i class="bi bi-shield-check"></i> Moderasi Tempat
        </a>
        <a href="/admin/reviews" class="nav-link-custom <?= url_is('admin/reviews*') ? 'active' : '' ?>">
            <i class="bi bi-chat-left-text"></i> Moderasi Review
        </a>
    </div>
    
    <div class="p-4 border-top" style="border-color: #374151 !important;">
        <a href="/" class="btn btn-sm btn-outline-secondary w-100 text-light mb-2"><i class="bi bi-globe me-2"></i>Lihat Web</a>
        <a href="/logout" class="btn btn-sm btn-danger w-100"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a>
    </div>
</div>

<!-- Main Wrapper -->
<div id="main-wrapper">
    <!-- Top Navbar -->
    <header class="top-navbar">
        <div class="fw-bold fs-5 text-dark">
            <a href="/admin/dashboard" class="text-decoration-none text-dark">
                Panel Administrasi - Tembalang Kuliner
            </a>
        </div>
        
        <div class="d-flex align-items-center gap-3">
            <button type="button" id="themeToggle" class="theme-toggle" title="Ganti tema">
                <i class="bi bi-moon-stars-fill"></i>
            </button>
            <?= $this->include('partials/notification_bell') ?>
            <?php if (session()->has('user_id')): ?>
                <div class="dropdown">
                    <a href="#" class="user-dropdown-toggle dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar">
                            <?= strtoupper(substr(session()->get('username'), 0, 1)) ?>
                        </div>
                        <span class="d-none d-md-inline"><?= esc(session()->get('username')) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3">
                        <li><span class="dropdown-item-text text-muted small fw-bold">Role: <?= ucfirst(session()->get('role')) ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2" href="/logout"><i class="bi bi-box-arrow-right me-2 text-danger"></i>Logout</a></li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <!-- Content Area -->
    <main class="content-area">
        
        <!-- Breadcrumbs otomatis & Tombol Kembali -->
        <?php if (!url_is('admin/dashboard')): ?>
            <div class="breadcrumb-custom">
                <a href="/admin/dashboard">Admin</a> 
                <?php if (isset($title)): ?>
                    <span class="separator">/</span> <?= esc($title) ?>
                <?php endif; ?>
            </div>
            
            <div class="mb-4">
                <a href="/admin/dashboard" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Panel Administrasi
                </a>
            </div>
        <?php endif; ?>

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
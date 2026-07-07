<!DOCTYPE html>
<html lang="id">
<head>
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= esc($title ?? 'Kuliner App') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        [data-bs-theme="dark"] body.bg-light { background-color: #0f1420 !important; }
        [data-bs-theme="dark"] .card { background: #161b28; color: #e5e7eb; }
        [data-bs-theme="dark"] .form-control { background-color: #1f2937; color: #e5e7eb; border-color: #374151; }
        [data-bs-theme="dark"] .text-muted { color: #9ca3af !important; }
    </style>
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h2 class="text-primary"><i class="bi bi-geo-alt-fill"></i> Kuliner</h2>
                            <p class="text-muted">Masuk ke akun Anda</p>
                        </div>

                        <form action="/login" method="POST">
                            <?= csrf_field(); ?>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?= old('email') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="mb-3 d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">Ingat saya</label>
                                </div>
                                <a href="/forgot-password" class="small">Lupa password?</a>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Masuk</button>
                        </form>

                        <div class="text-center mt-3">
                            <p>Belum punya akun? <a href="/register">Daftar</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= base_url('assets/js/app-ui.js') ?>"></script>
    <?php if (session()->getFlashdata('error')): ?>
        <script>Toast.fire({ icon: 'error', title: <?= json_encode(session()->getFlashdata('error')) ?> });</script>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
        <script>Toast.fire({ icon: 'success', title: <?= json_encode(session()->getFlashdata('success')) ?> });</script>
    <?php endif; ?>
</body>
</html>

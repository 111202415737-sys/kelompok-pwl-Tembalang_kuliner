<!DOCTYPE html>
<html lang="id">
<head>
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - <?= esc($title ?? 'Kuliner App') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        [data-bs-theme="dark"] body.bg-light { background-color: #0f1420 !important; }
        [data-bs-theme="dark"] .card { background: #161b28; color: #e5e7eb; }
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select { background-color: #1f2937; color: #e5e7eb; border-color: #374151; }
        [data-bs-theme="dark"] .text-muted { color: #9ca3af !important; }
    </style>
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h2 class="text-primary"><i class="bi bi-geo-alt-fill"></i> Kuliner</h2>
                            <p class="text-muted">Daftar akun baru</p>
                        </div>

                        <?php if (session()->getFlashdata('errors')): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                        <li><?= esc($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="/register" method="POST">
                            <?= csrf_field(); ?>
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" value="<?= old('username') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?= old('email') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Nomor WhatsApp <span class="text-muted small">(opsional, untuk notifikasi)</span></label>
                                <input type="text" class="form-control" id="phone" name="phone" placeholder="08123456789" value="<?= old('phone') ?>">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                                <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                            </div>
                            <div class="mb-3">
                                <label for="role" class="form-label">Daftar sebagai</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="">Pilih role</option>
                                    <option value="contributor" <?= old('role') === 'contributor' ? 'selected' : '' ?>>Kontributor - Submit tempat makan</option>
                                    <option value="pengunjung" <?= old('role') === 'pengunjung' ? 'selected' : '' ?>>Pengunjung - Browse & Review</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Daftar</button>
                        </form>

                        <div class="text-center mt-3">
                            <p>Sudah punya akun? <a href="/login">Login</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - <?= esc($title ?? 'Kuliner App') ?></title>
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
                            <h2 class="text-primary"><i class="bi bi-key-fill"></i> Lupa Password</h2>
                            <p class="text-muted">Masukkan email akun Anda, kami kirimkan tautan reset password.</p>
                        </div>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('errors')): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                        <li><?= esc($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="/forgot-password" method="POST">
                            <?= csrf_field(); ?>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?= old('email') ?>" required autofocus>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Kirim Tautan Reset</button>
                        </form>

                        <div class="text-center mt-3">
                            <p><a href="/login">&larr; Kembali ke Login</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

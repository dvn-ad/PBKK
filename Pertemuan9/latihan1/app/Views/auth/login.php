<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login &middot; PBKK Latihan 1</title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="d-flex align-items-center gap-2 mb-4">
            <span class="brand-mark">&#127891;</span>
            <div>
                <div class="fw-bold">PBKK Latihan 1</div>
                <div class="small text-muted">Login Administrator</div>
            </div>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('login') ?>">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= esc(old('email', 'admin@pbkk.test')) ?>" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" value="admin123" required>
            </div>
            <button class="btn btn-brand w-100 py-2">Masuk</button>
        </form>

        <div class="mt-4 p-3 rounded-3 bg-light small">
            <div class="fw-semibold mb-1">Akun demo</div>
            <div>Email: <code>admin@pbkk.test</code></div>
            <div>Password: <code>admin123</code></div>
        </div>
        <a href="<?= base_url('/') ?>" class="d-block text-center small mt-3 text-decoration-none">&larr; Kembali ke beranda</a>
    </div>
</div>
</body>
</html>

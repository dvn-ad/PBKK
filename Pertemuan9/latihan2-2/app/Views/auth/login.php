<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk &middot; Toko Online PBKK</title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="d-flex align-items-center gap-2 mb-4">
            <span class="brand-mark">&#128722;</span>
            <div>
                <div class="fw-bold">Toko Online PBKK</div>
                <div class="small text-muted">Masuk ke akun Anda</div>
            </div>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php $errors = session()->getFlashdata('errors'); ?>
        <?php if (is_array($errors) && $errors !== []): ?>
            <div class="alert alert-danger py-2 small mb-3">
                <ul class="mb-0 ps-3">
                    <?php foreach ($errors as $err): ?><li><?= esc($err) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('login') ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control"
                       value="<?= esc(old('email', 'user@pbkk.test')) ?>" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control"
                       value="user123" required>
            </div>
            <button class="btn btn-brand w-100 py-2">Masuk</button>
        </form>

        <div class="mt-4 p-3 rounded-3 bg-light small">
            <div class="fw-semibold mb-1">Akun demo</div>
            <div>Admin: <code>admin@pbkk.test</code> / <code>admin123</code></div>
            <div>User: <code>user@pbkk.test</code> / <code>user123</code></div>
        </div>
        <div class="d-flex justify-content-between mt-3 small">
            <a href="<?= base_url('/') ?>" class="text-decoration-none">&larr; Kembali ke katalog</a>
            <a href="<?= base_url('register') ?>" class="text-decoration-none">Daftar akun &rarr;</a>
        </div>
    </div>
</div>
</body>
</html>

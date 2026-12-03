<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun &middot; Toko Online PBKK</title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
</head>
<body>
<div class="login-wrap">
    <div class="login-card login-card-wide">
        <div class="d-flex align-items-center gap-2 mb-4">
            <span class="brand-mark">&#128100;</span>
            <div>
                <div class="fw-bold">Buat Akun Baru</div>
                <div class="small text-muted">Daftar untuk mulai berbelanja</div>
            </div>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php $errors = session()->getFlashdata('errors'); ?>
        <?php if (is_array($errors) && $errors !== []): ?>
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    <?php foreach ($errors as $err): ?><li><?= esc($err) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('register') ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?= esc(old('name')) ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required>
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" minlength="6" required>
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="password_confirm">Konfirmasi Password</label>
                    <input type="password" id="password_confirm" name="password_confirm" class="form-control" minlength="6" required>
                </div>
                <div class="col-12">
                    <label class="form-label" for="telepon">Telepon <span class="text-muted fw-normal">(opsional)</span></label>
                    <input type="text" id="telepon" name="telepon" class="form-control" value="<?= esc(old('telepon')) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label" for="alamat">Alamat <span class="text-muted fw-normal">(opsional)</span></label>
                    <textarea id="alamat" name="alamat" rows="2" class="form-control"><?= esc(old('alamat')) ?></textarea>
                </div>
            </div>
            <button class="btn btn-brand w-100 py-2 mt-3">Daftar Sekarang</button>
        </form>

        <div class="text-center small mt-3">
            Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk di sini</a>
        </div>
        <a href="<?= base_url('/') ?>" class="d-block text-center small mt-2 text-decoration-none">&larr; Kembali ke katalog</a>
    </div>
</div>
</body>
</html>

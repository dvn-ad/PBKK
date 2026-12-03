<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login &middot; SIAKAD</title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="d-flex align-items-center gap-2 mb-4">
            <span class="brand-mark">&#127891;</span>
            <div>
                <div class="fw-bold">SIAKAD</div>
                <div class="small text-muted">Sistem Informasi Akademik &middot; ITS</div>
            </div>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    <?php foreach ((array) session()->getFlashdata('errors') as $e): ?>
                        <li><?= esc($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('login') ?>" autocomplete="off">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="<?= esc(old('email', 'admin@pbkk.test')) ?>" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" value="admin123" required>
            </div>
            <button class="btn btn-brand w-100 py-2">Masuk ke SIAKAD</button>
        </form>

        <div class="mt-4">
            <div class="small fw-semibold text-muted text-uppercase mb-2" style="letter-spacing:.08em;">Akun demo</div>
            <div class="d-grid gap-2">
                <button type="button" class="btn btn-sm btn-outline-secondary text-start demo-akun" data-email="admin@pbkk.test" data-password="admin123">
                    <strong>Administrator</strong> &mdash; admin@pbkk.test / admin123
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary text-start demo-akun" data-email="dosen@pbkk.test" data-password="dosen123">
                    <strong>Dosen</strong> &mdash; dosen@pbkk.test / dosen123
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary text-start demo-akun" data-email="mahasiswa@pbkk.test" data-password="mhs123">
                    <strong>Mahasiswa</strong> &mdash; mahasiswa@pbkk.test / mhs123
                </button>
            </div>
        </div>

        <a href="<?= base_url('identitas') ?>" class="d-block text-center small mt-3 text-decoration-none">&larr; Informasi kampus</a>
    </div>
</div>
<script>
document.querySelectorAll('.demo-akun').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.getElementById('email').value = btn.dataset.email;
        document.getElementById('password').value = btn.dataset.password;
        document.getElementById('email').focus();
    });
});
</script>
</body>
</html>

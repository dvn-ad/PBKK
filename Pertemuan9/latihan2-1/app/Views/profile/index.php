<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Profil Akun</h1>
        <p class="section-sub mb-0">Informasi akun dan pengaturan password.</p>
    </div>
    <span class="badge text-bg-light border"><?= esc(label_role($user['role'])) ?></span>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card-soft p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="avatar" style="width:58px;height:58px;font-size:1.25rem;"><?= esc(strtoupper(substr($user['name'], 0, 1))) ?></span>
                <div>
                    <div class="fw-bold"><?= esc($user['name']) ?></div>
                    <div class="small text-muted"><?= esc($user['email']) ?></div>
                </div>
            </div>

            <dl class="row info-list mb-0">
                <dt class="col-sm-4">Role</dt>
                <dd class="col-sm-8"><?= esc(label_role($user['role'])) ?></dd>

                <dt class="col-sm-4">User ID</dt>
                <dd class="col-sm-8">#<?= esc($user['id']) ?></dd>

                <?php if ($user['role'] === 'mahasiswa' && $ref): ?>
                    <dt class="col-sm-4">NIM</dt>
                    <dd class="col-sm-8"><?= esc($ref['nim']) ?></dd>
                    <dt class="col-sm-4">Nama Data</dt>
                    <dd class="col-sm-8"><?= esc($ref['nama']) ?></dd>
                    <dt class="col-sm-4">Angkatan</dt>
                    <dd class="col-sm-8"><?= esc($ref['angkatan']) ?></dd>
                <?php elseif ($user['role'] === 'dosen' && $ref): ?>
                    <dt class="col-sm-4">NIDN</dt>
                    <dd class="col-sm-8"><?= esc($ref['nidn']) ?></dd>
                    <dt class="col-sm-4">Nama Data</dt>
                    <dd class="col-sm-8"><?= esc($ref['nama']) ?></dd>
                <?php endif; ?>
            </dl>

            <div class="d-flex gap-2 mt-4">
                <?php if ($user['role'] === 'mahasiswa'): ?>
                    <a href="<?= base_url('transkrip') ?>" class="btn btn-outline-primary btn-sm">Lihat Transkrip</a>
                <?php endif; ?>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-soft p-4 h-100">
            <h2 class="h6 fw-bold mb-1">Ubah Password</h2>
            <p class="section-sub mb-3">Gunakan minimal 6 karakter.</p>

            <form method="post" action="<?= base_url('profil/password') ?>" autocomplete="off">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Password Lama *</label>
                    <input type="password" name="password_lama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru *</label>
                    <input type="password" name="password_baru" class="form-control" minlength="6" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password Baru *</label>
                    <input type="password" name="konfirmasi" class="form-control" minlength="6" required>
                </div>
                <button class="btn btn-brand px-4">Simpan Password</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h1 class="section-title h3 mb-1">Hubungi Kami</h1>
<p class="section-sub mb-4">Kirim pesan melalui form berikut. Data akan disimpan ke tabel <code>pesan</code> melalui Model.</p>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<?php if ($errors): ?>
    <div class="alert alert-danger">
        <ul class="mb-0 small">
            <?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-soft p-4">
            <form method="post" action="<?= base_url('contact') ?>">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" value="<?= esc(old('nama')) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Subjek</label>
                        <input type="text" name="subjek" class="form-control" value="<?= esc(old('subjek')) ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Pesan</label>
                        <textarea name="pesan" rows="5" class="form-control" required><?= esc(old('pesan')) ?></textarea>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-brand px-4">Kirim Pesan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-soft p-4 h-100">
            <h2 class="h6 fw-bold mb-3">Informasi Kontak</h2>
            <p class="small mb-2"><strong>Nama:</strong> Davin Adiputra Suryolaksana</p>
            <p class="small mb-2"><strong>NRP:</strong> 5025241220</p>
            <p class="small mb-2"><strong>Kelas:</strong> PBKK-C</p>
            <p class="small mb-2"><strong>Prodi:</strong> Teknik Informatika</p>
            <p class="small mb-0"><strong>Email:</strong> davin@student.its.ac.id</p>
            <hr>
            <p class="small text-muted mb-0">Halaman ini juga menjadi bukti latihan <em>Router dan Controller</em>: route <code>/contact</code> diarahkan ke method <code>Page::contact()</code>.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

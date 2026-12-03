<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="hero mb-4">
    <span class="hero-badge">&#10024; PBKK Pertemuan 9 &middot; Latihan 1</span>
    <h1 class="display-6 mb-2">Davin Adiputra Suryolaksana</h1>
    <p class="lead mb-4">Mahasiswa Teknik Informatika &mdash; Institut Teknologi Sepuluh Nopember</p>

    <div class="row g-2 g-md-3" style="max-width: 760px;">
        <div class="col-6 col-md-3"><div class="info-tile"><div class="k">NRP</div><div class="v">5025241220</div></div></div>
        <div class="col-6 col-md-3"><div class="info-tile"><div class="k">Kelas</div><div class="v">PBKK-C</div></div></div>
        <div class="col-6 col-md-3"><div class="info-tile"><div class="k">Program Studi</div><div class="v">Teknik Informatika</div></div></div>
        <div class="col-6 col-md-3"><div class="info-tile"><div class="k">Angkatan</div><div class="v">2024</div></div></div>
    </div>

    <div class="mt-4 d-flex flex-wrap gap-2">
        <a href="<?= base_url('mahasiswa') ?>" class="btn btn-light fw-semibold">Lihat Data Mahasiswa</a>
        <a href="<?= base_url('about') ?>" class="btn btn-outline-light">Tentang Aplikasi</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-soft p-4 h-100">
            <h2 class="section-title h5 mb-1">Selamat datang di aplikasi Latihan 1</h2>
            <p class="section-sub mb-3">Aplikasi ini dibuat untuk memenuhi tujuh sub-latihan pada materi PBKK-2 Pengenalan Framework CodeIgniter.</p>

            <div class="row g-2">
                <?php
                $items = [
                    '1. Instalasi &amp; konfigurasi CodeIgniter 4',
                    '2. Router dan Controller (about &amp; contact)',
                    '3. View dengan Bootstrap 5',
                    '4. Template SBAdmin: navbar, sidebar, footer',
                    '5. Model dan CRUD data mahasiswa',
                    '6. Penanganan file upload foto',
                    '7. Autentikasi &amp; hak akses administrator',
                ];
                foreach ($items as $item): ?>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-2 py-1">
                            <span class="badge rounded-pill badge-soft mt-1">&#10003;</span>
                            <span class="small"><?= $item ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-soft p-4 h-100">
            <h2 class="section-title h6 text-uppercase text-muted mb-3">Teknologi yang Digunakan</h2>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge text-bg-primary">PHP <?= esc(PHP_VERSION) ?></span>
                <span class="badge text-bg-dark">CodeIgniter 4.7</span>
                <span class="badge text-bg-info">MySQL 8</span>
                <span class="badge text-bg-secondary">Bootstrap 5.3</span>
                <span class="badge text-bg-success">Docker</span>
            </div>
            <p class="small text-muted mb-3">Pola arsitektur yang dipakai adalah MVC (Model &ndash; View &ndash; Controller) sehingga logika data, tampilan, dan alur permintaan dipisahkan dengan jelas.</p>
            <a href="<?= base_url('contact') ?>" class="btn btn-brand w-100">Kirim Pesan ke Pengembang</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

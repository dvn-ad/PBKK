<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1"><?= esc($halaman['judul'] ?? 'Tentang Kampus') ?></h1>
        <p class="section-sub mb-0">Sejarah singkat dan gambaran umum institusi.</p>
    </div>
    <span class="badge text-bg-light border">Profil</span>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-soft p-4 h-100">
            <?php if ($halaman): ?>
                <div class="small" style="line-height:1.9; white-space: pre-line;"><?= esc($halaman['konten']) ?></div>
            <?php else: ?>
                <p class="text-muted mb-0">Konten tentang kampus belum tersedia.</p>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-soft p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Sekilas ITS</h2>
            <dl class="row info-list mb-0">
                <dt class="col-5">Berdiri</dt><dd class="col-7">10 November 1957</dd>
                <dt class="col-5">Lokasi</dt><dd class="col-7">Sukolilo, Surabaya</dd>
                <dt class="col-5">Status</dt><dd class="col-7">Perguruan Tinggi Negeri</dd>
                <dt class="col-5">Sistem</dt><dd class="col-7">SIAKAD berbasis web</dd>
            </dl>
        </div>
        <div class="card-soft p-4">
            <h2 class="h6 fw-bold mb-2">Aplikasi SIAKAD</h2>
            <p class="small text-muted mb-3">Aplikasi ini dibangun menggunakan CodeIgniter 4, MySQL, dan Bootstrap 5 sebagai tugas mata kuliah Pengembangan Berbasis Kerangka Kerja.</p>
            <a href="<?= base_url('informasi') ?>" class="btn btn-brand w-100">Lihat Informasi Kampus</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

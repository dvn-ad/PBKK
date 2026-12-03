<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1"><?= esc($halaman['judul'] ?? 'Informasi Kampus') ?></h1>
        <p class="section-sub mb-0">Informasi layanan akademik dan administrasi.</p>
    </div>
    <span class="badge text-bg-light border">Pengumuman</span>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-soft p-4 h-100">
            <?php if ($halaman): ?>
                <div class="small" style="line-height:1.9; white-space: pre-line;"><?= esc($halaman['konten']) ?></div>
            <?php else: ?>
                <p class="text-muted mb-0">Konten informasi kampus belum tersedia.</p>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-soft p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Pintasan</h2>
            <div class="d-grid gap-2">
                <a href="<?= base_url('krs') ?>" class="btn btn-outline-primary text-start">&#128203; Kartu Rencana Studi</a>
                <a href="<?= base_url('khs') ?>" class="btn btn-outline-primary text-start">&#128209; Kartu Hasil Studi</a>
                <a href="<?= base_url('transkrip') ?>" class="btn btn-outline-primary text-start">&#128196; Transkrip Nilai</a>
                <a href="<?= base_url('kontak') ?>" class="btn btn-outline-primary text-start">&#9993; Hubungi Kami</a>
            </div>
        </div>
        <div class="card-soft p-4">
            <h2 class="h6 fw-bold mb-2">Jam Layanan</h2>
            <p class="small mb-1">Senin &ndash; Jumat</p>
            <p class="fw-bold mb-3">08.00 &ndash; 16.00 WIB</p>
            <p class="small text-muted mb-0">Istirahat 12.00 &ndash; 13.00 WIB. Layanan tutup pada hari libur nasional.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

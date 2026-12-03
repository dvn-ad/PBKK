<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card-soft p-5 text-center mx-auto" style="max-width: 560px;">
    <div class="stat-icon mx-auto" style="background:#fee2e2;color:#b91c1c;">&#128274;</div>
    <h1 class="section-title h4 mt-3">Akses Ditolak</h1>
    <p class="section-sub">Halaman ini hanya dapat diakses oleh pengguna dengan hak akses yang sesuai.</p>
    <div class="d-flex justify-content-center gap-2 mt-3">
        <a href="<?= base_url('dashboard') ?>" class="btn btn-brand">Kembali ke Dashboard</a>
        <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary">Beranda</a>
    </div>
</div>
<?= $this->endSection() ?>

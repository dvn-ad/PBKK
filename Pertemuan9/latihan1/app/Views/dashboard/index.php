<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Dashboard</h1>
        <p class="section-sub mb-0">Ringkasan data aplikasi Latihan 1.</p>
    </div>
    <a href="<?= base_url('mahasiswa/create') ?>" class="btn btn-brand">+ Tambah Mahasiswa</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon">&#128218;</div>
            <div class="stat-value"><?= esc($totalMahasiswa) ?></div>
            <div class="stat-label">Total Mahasiswa</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon">&#127979;</div>
            <div class="stat-value"><?= esc($totalJurusan) ?></div>
            <div class="stat-label">Jurusan Terdaftar</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon">&#9993;</div>
            <div class="stat-value"><?= esc($totalPesan) ?></div>
            <div class="stat-label">Pesan Masuk</div>
        </div>
    </div>
</div>

<div class="card-soft p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-bold mb-0">Mahasiswa Terbaru</h2>
        <a href="<?= base_url('mahasiswa') ?>" class="small">Lihat semua &rarr;</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Angkatan</th></tr>
            </thead>
            <tbody>
            <?php foreach ($terbaru as $row): ?>
                <tr>
                    <td class="small"><?= esc($row['nim']) ?></td>
                    <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                    <td><span class="badge badge-soft"><?= esc($row['jurusan']) ?></span></td>
                    <td class="small text-muted"><?= esc($row['angkatan']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $terbaru): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

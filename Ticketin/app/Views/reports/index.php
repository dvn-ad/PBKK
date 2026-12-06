<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2>Laporan</h2>
<div class="row row-cols-1 row-cols-md-3 g-4">
    <div class="col">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Laporan Penjualan</h5>
                <p class="card-text text-muted">Rekap penjualan tiket per acara dan per kategori.</p>
                <a href="/admin/reports/sales" class="btn btn-outline-primary">Lihat Laporan</a>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Daftar Peserta</h5>
                <p class="card-text text-muted">Daftar peserta per acara dengan status pembayaran.</p>
                <a href="/admin/reports/attendees" class="btn btn-outline-primary">Lihat Peserta</a>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Laporan Kehadiran</h5>
                <p class="card-text text-muted">Rekap check-in peserta per periode waktu.</p>
                <a href="/admin/reports/attendance" class="btn btn-outline-primary">Lihat Kehadiran</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2>Dashboard Petugas</h2>
<div class="row row-cols-1 row-cols-md-3 g-4 mb-4">
    <div class="col">
        <div class="stat-card">
            <div class="stat-number" id="totalChecked"><?= (int) ($stats['checked_today'] ?? 0) ?></div>
            <div class="stat-label">Total Check-in Hari Ini</div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-number" id="totalValid"><?= (int) ($stats['valid'] ?? 0) ?></div>
            <div class="stat-label">Tiket Valid</div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-number" id="totalUsed"><?= (int) ($stats['used'] ?? 0) ?></div>
            <div class="stat-label">Telah Check-in</div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <h5 class="card-title">Validasi Tiket</h5>
        <p class="text-muted">Gunakan menu <strong>Scan QR</strong> di sebelah kiri untuk memindai dan memvalidasi tiket peserta.</p>
        <a href="/officer/scan" class="btn btn-primary"><i class="bi bi-camera"></i> Buka Scanner QR</a>
        <a href="/officer/history" class="btn btn-outline-primary ms-2"><i class="bi bi-clock-history"></i> Riwayat Check-in</a>
    </div>
</div>
<?= $this->endSection() ?>

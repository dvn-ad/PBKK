<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Dashboard Petugas</h2>
        <p class="text-muted mb-0">Ringkasan check-in hari ini dan akses cepat validasi kode tiket.</p>
    </div>
    <a href="/officer/validate" class="btn btn-primary">
        <i class="bi bi-patch-check me-1"></i> Validasi Kode Tiket
    </a>
</div>

<div class="row row-cols-1 row-cols-md-3 g-4 mb-4">
    <div class="col">
        <div class="stat-card">
            <div class="icon-badge bg-primary-subtle text-primary"><i class="bi bi-calendar-check fs-4"></i></div>
            <div>
                <div class="stat-number" id="totalChecked"><?= (int) ($stats['checked_today'] ?? 0) ?></div>
                <div class="stat-label">Check-in Hari Ini</div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="icon-badge bg-success-subtle text-success"><i class="bi bi-ticket-perforated fs-4"></i></div>
            <div>
                <div class="stat-number" id="totalValid"><?= (int) ($stats['valid'] ?? 0) ?></div>
                <div class="stat-label">Tiket Valid</div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="icon-badge bg-warning-subtle text-warning"><i class="bi bi-person-check fs-4"></i></div>
            <div>
                <div class="stat-number" id="totalUsed"><?= (int) ($stats['used'] ?? 0) ?></div>
                <div class="stat-label">Telah Check-in</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-2">Validasi Tiket Peserta</h5>
        <p class="text-muted mb-3">
            Masukkan kode unik yang tertera pada e-ticket peserta untuk memverifikasi status pembayaran dan mencatat kehadiran.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="/officer/validate" class="btn btn-primary">
                <i class="bi bi-patch-check me-1"></i> Buka Form Validasi
            </a>
            <a href="/officer/history" class="btn btn-outline-primary">
                <i class="bi bi-clock-history me-1"></i> Riwayat Check-in
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

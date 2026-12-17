<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2>Laporan Penjualan</h2>
<form method="get" class="row g-3 mb-4" action="/admin/reports/sales">
    <div class="col-md-3">
        <label class="form-label">Dari Tanggal</label>
        <input type="date" name="start_date" class="form-control" value="<?= esc($startDate) ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Sampai Tanggal</label>
        <input type="date" name="end_date" class="form-control" value="<?= esc($endDate) ?>">
    </div>
    <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-primary w-100">Tampilkan</button>
    </div>
    <div class="col-md-2 d-flex align-items-end">
        <a href="/admin/reports/sales/pdf?start_date=<?= urlencode($startDate) ?>&end_date=<?= urlencode($endDate) ?>" class="btn btn-danger w-100">
            <i class="bi bi-file-earmark-pdf"></i> Download PDF
        </a>
    </div>
</form>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-number">Rp<?= number_format($summary['total_revenue'] ?? 0, 0, ',', '.') ?></div>
            <div class="stat-label">Total Pendapatan</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-number"><?= $summary['total_bookings'] ?? 0 ?></div>
            <div class="stat-label">Total Pemesanan</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Penjualan per Acara</h5>
                <?php if (empty($perEvent)): ?>
                    <p class="text-muted">Tidak ada data.</p>
                <?php else: ?>
                    <table class="table align-middle">
                        <thead><tr><th>Acara</th><th>Pemesanan</th><th>Pendapatan</th></tr></thead>
                        <tbody>
                            <?php foreach ($perEvent as $e): ?>
                            <tr>
                                <td><?= esc($e['event_name']) ?></td>
                                <td><?= (int)$e['bookings'] ?></td>
                                <td>Rp<?= number_format((float)$e['revenue'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Penjualan per Kategori Tiket</h5>
                <?php if (empty($perCategory)): ?>
                    <p class="text-muted">Tidak ada data.</p>
                <?php else: ?>
                    <table class="table align-middle">
                        <thead><tr><th>Kategori</th><th>Terjual</th><th>Pendapatan</th></tr></thead>
                        <tbody>
                            <?php foreach ($perCategory as $c): ?>
                            <tr>
                                <td><?= esc($c['ticket_name']) ?></td>
                                <td><?= (int)$c['qty'] ?></td>
                                <td>Rp<?= number_format((float)$c['revenue'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<a href="/admin/reports" class="btn btn-outline-primary">Kembali</a>
<?= $this->endSection() ?>

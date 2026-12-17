<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2 class="mb-4">Dashboard Admin</h2>
<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 mb-4">
    <div class="col">
        <div class="stat-card">
            <div class="stat-number"><?= $stats['total_events'] ?? 0 ?></div>
            <div class="stat-label">Total Acara</div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-number"><?= $stats['total_tickets'] ?? 0 ?></div>
            <div class="stat-label">Kuota Tiket</div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-number"><?= $stats['total_sold'] ?? 0 ?></div>
            <div class="stat-label">Tiket Terjual</div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-number">Rp<?= number_format($stats['revenue'] ?? 0, 0, ',', '.') ?></div>
            <div class="stat-label">Pendapatan</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Transaksi Terbaru</h5>
                <?php if (empty($recent)): ?>
                    <p class="text-muted">Belum ada transaksi.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th>Kode Booking</th><th>Pengguna</th><th>Acara</th><th>Total</th><th>Status</th></tr></thead>
                            <tbody>
                                <?php foreach ($recent as $r): ?>
                                <tr>
                                    <td><strong><?= esc($r['booking_code']) ?></strong></td>
                                    <td><?= esc($r['user_name'] ?? '-') ?></td>
                                    <td><?= esc($r['event_name'] ?? '-') ?></td>
                                    <td>Rp<?= number_format($r['total_amount'], 0, ',', '.') ?></td>
                                    <td><span class="badge bg-<?= $r['status'] === 'Paid' ? 'success' : 'warning' ?>"><?= esc($r['status']) ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Aksi Cepat</h5>
                <a href="/admin/events" class="btn btn-outline-primary w-100 mb-2">Kelola Acara</a>
                <a href="/admin/users" class="btn btn-outline-primary w-100 mb-2">Kelola Pengguna</a>
                <a href="/admin/reports/sales" class="btn btn-outline-primary w-100 mb-2">Laporan Penjualan</a>
                <a href="/admin/payments" class="btn btn-outline-primary w-100">Data Pembayaran</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

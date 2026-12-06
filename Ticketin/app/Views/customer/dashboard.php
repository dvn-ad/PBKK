<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2>Dashboard Pelanggan</h2>
<div class="row row-cols-1 row-cols-md-3 g-4 mb-4">
    <div class="col">
        <div class="stat-card">
            <div class="stat-number" id="totalBookings"><?= (int) ($stats['total_bookings'] ?? 0) ?></div>
            <div class="stat-label">Total Pemesanan</div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-number" id="paidBookings"><?= (int) ($stats['paid_bookings'] ?? 0) ?></div>
            <div class="stat-label">Telah Dibayar</div>
        </div>
    </div>
    <div class="col">
        <div class="stat-card">
            <div class="stat-number" id="ticketsOwned"><?= (int) ($stats['tickets_owned'] ?? 0) ?></div>
            <div class="stat-label">Tiket Saya</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Pemesanan Terbaru</h5>
        <?php if (empty($bookings)): ?>
            <p class="text-muted">Belum ada pemesanan.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr><th>Kode Booking</th><th>Acara</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><strong><?= esc($b['booking_code']) ?></strong></td>
                            <td><?= esc($b['event_name'] ?? '-') ?></td>
                            <td>Rp<?= number_format($b['total_amount'], 0, ',', '.') ?></td>
                            <td><span class="badge bg-<?= $b['status'] === 'Paid' ? 'success' : 'warning' ?>"><?= esc($b['status']) ?></span></td>
                            <td><a href="/customer/bookings/<?= esc($b['booking_code']) ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

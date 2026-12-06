<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2>Detail Booking</h2>
<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">Booking: <?= esc($booking['booking_code']) ?></h5>
        <p class="text-muted"><strong>Acara:</strong> <?= esc($booking['event_name'] ?? '-') ?></p>
        <p class="text-muted"><strong>Tanggal Booking:</strong> <?= esc($booking['booking_date']) ?></p>
        <div class="d-flex justify-content-between">
            <span class="text-muted">Total Pembayaran</span>
            <span class="fw-bold text-primary">Rp<?= number_format($booking['total_amount'], 0, ',', '.') ?></span>
        </div>
        <span class="badge bg-<?= $booking['status'] === 'Paid' ? 'success' : 'warning' ?>">
            Status: <?= esc($booking['status']) ?>
        </span>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Detail Tiket</h5>
        <?php if (empty($items)): ?>
            <p class="text-muted">Tidak ada detail tiket.</p>
        <?php else: ?>
            <table class="table align-middle">
                <thead>
                    <tr><th>Kategori</th><th>Jumlah</th><th>Harga Satuan</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= esc($item['ticket_name'] ?? '-') ?></td>
                        <td><?= esc($item['quantity']) ?></td>
                        <td>Rp<?= number_format($item['unit_price'], 0, ',', '.') ?></td>
                        <td>Rp<?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
<a href="/customer/bookings" class="btn btn-outline-primary">Kembali</a>
<?= $this->endSection() ?>

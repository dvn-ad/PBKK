<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2>Riwayat Pemesanan</h2>
<?php if (empty($bookings)): ?>
    <div class="text-center text-muted py-4">Belum ada pemesanan.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Acara</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                <tr>
                    <td><strong><?= esc($b['booking_code']) ?></strong></td>
                    <td><?= esc($b['event_name'] ?? '-') ?></td>
                    <td><?= esc($b['booking_date']) ?></td>
                    <td>Rp<?= number_format($b['total_amount'], 0, ',', '.') ?></td>
                    <td>
                        <span class="badge bg-<?= 
                            $b['status'] === 'Paid' ? 'success' :
                            ($b['status'] === 'Pending' ? 'warning' :
                            ($b['status'] === 'Expired' ? 'secondary' : 'danger')) ?>">
                            <?= esc($b['status']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="/customer/bookings/<?= esc($b['booking_code']) ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

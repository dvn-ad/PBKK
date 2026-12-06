<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Data Pembayaran</h2>
        <p class="text-muted mb-0">Verifikasi pembayaran manual akan otomatis menerbitkan e-ticket.</p>
    </div>
    <a href="/admin/dashboard" class="btn btn-outline-primary">Kembali</a>
</div>
<?php if (empty($payments)): ?>
    <div class="text-center text-muted py-4">Belum ada data pembayaran.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Referensi</th><th>Pengguna</th><th>Acara</th><th>Metode</th>
                    <th>Jumlah</th><th>Status Bayar</th><th>Status Booking</th><th>Tanggal</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                <tr>
                    <td><strong><?= esc($p['payment_reference']) ?></strong></td>
                    <td><?= esc($p['user_name'] ?? '-') ?></td>
                    <td><?= esc($p['event_name'] ?? '-') ?></td>
                    <td><span class="text-uppercase"><?= esc($p['payment_method']) ?></span></td>
                    <td>Rp<?= number_format($p['amount'], 0, ',', '.') ?></td>
                    <td><span class="badge bg-<?= $p['payment_status'] === 'Paid' ? 'success' : ($p['payment_status'] === 'Pending' ? 'warning' : 'danger') ?>"><?= esc($p['payment_status']) ?></span></td>
                    <td><span class="badge bg-<?= $p['booking_status'] === 'Paid' ? 'success' : 'secondary' ?>"><?= esc($p['booking_status'] ?? '-') ?></span></td>
                    <td><?= esc($p['created_at']) ?></td>
                    <td>
                        <?php if ($p['payment_status'] === 'Pending'): ?>
                            <form action="/admin/payments/<?= (int) $p['id'] ?>/verify" method="post" onsubmit="return confirm('Verifikasi pembayaran ini sebagai Lunas?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-success">Tandai Lunas</button>
                            </form>
                        <?php else: ?>
                            <span class="text-muted small">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

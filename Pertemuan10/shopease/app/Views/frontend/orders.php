<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Riwayat Pesanan</h3>

<?php if (empty($orders)): ?>
    <div class="text-center py-4">
        <p>Belum ada pesanan.</p>
        <a href="/katalog" class="btn btn-primary">Mulai Belanja</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No. Order</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= esc($order['order_number']) ?></td>
                        <td><?= esc($order['order_date']) ?></td>
                        <td>Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge bg-<?= $order['order_status'] === 'completed' ? 'success' : ($order['order_status'] === 'cancelled' ? 'danger' : 'primary') ?>">
                                <?= esc(ucfirst(str_replace('_', ' ', $order['order_status']))) ?>
                            </span>
                        </td>
                        <td>
                            <a href="/orders/detail/<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

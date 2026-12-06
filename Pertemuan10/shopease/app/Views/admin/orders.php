<?= $this->extend('layouts/admin_main') ?>
<?= $this->section('content') ?>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No. Order</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><?= esc($o['order_number']) ?></td>
                    <td><?= esc($o['user_name'] ?? '-') ?></td>
                    <td><?= esc($o['order_date']) ?></td>
                    <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                    <td>
                        <form action="/admin/orders/update-status/<?= $o['id'] ?>" method="POST" class="d-inline">
                            <select name="order_status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="pending_payment" <?= $o['order_status'] === 'pending_payment' ? 'selected' : '' ?>>Pending</option>
                                <option value="waiting_verification" <?= $o['order_status'] === 'waiting_verification' ? 'selected' : '' ?>>Waiting Verification</option>
                                <option value="processing" <?= $o['order_status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                                <option value="shipped" <?= $o['order_status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                                <option value="completed" <?= $o['order_status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                                <option value="cancelled" <?= $o['order_status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <a href="/admin/orders/detail/<?= $o['id'] ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>

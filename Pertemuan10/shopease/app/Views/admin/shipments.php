<?= $this->extend('layouts/admin_main') ?>
<?= $this->section('content') ?>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No. Order</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Kurir</th>
                <th>Resi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><?= esc($o['order_number']) ?></td>
                    <td><?= esc($o['user_name'] ?? '-') ?></td>
                    <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                    <td>
                        <form action="/admin/shipments/update/<?= $o['id'] ?>" method="POST" class="d-flex gap-2">
                            <input type="text" name="courier" class="form-control form-control-sm" placeholder="Kurir" required>
                            <input type="text" name="tracking_number" class="form-control form-control-sm" placeholder="No. Resi" required>
                            <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                        </form>
                    </td>
                    <td>-</td>
                    <td>
                        <a href="/admin/orders/detail/<?= $o['id'] ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>

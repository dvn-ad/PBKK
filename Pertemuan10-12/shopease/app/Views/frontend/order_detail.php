<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Detail Pesanan #<?= esc($order['order_number']) ?></h3>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <p><strong>Tanggal:</strong> <?= esc($order['order_date']) ?></p>
                <p><strong>Status Pesanan:</strong> <span class="badge bg-info"><?= esc($order['order_status']) ?></span></p>
                <p><strong>Status Pembayaran:</strong> 
                    <span class="badge bg-<?= $payment['payment_status'] ?? 'secondary' ?>">
                        <?= esc(ucfirst($payment['payment_status'] ?? '-')) ?>
                    </span>
                </p>
                
                <h6>Item Pesanan:</h6>
                <table class="table">
                    <thead>
                        <tr><th>Produk</th><th class="text-center">Qty</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= esc($item['product_name']) ?></td>
                                <td class="text-center"><?= $item['quantity'] ?></td>
                                <td class="text-end">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                <td class="text-end">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="fw-bold text-end">Total: Rp <?= number_format($order['total'], 0, ',', '.') ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <?php if ($shipment): ?>
            <div class="card">
                <div class="card-body">
                    <h5>Informasi Pengiriman</h5>
                    <p><strong>Kurir:</strong> <?= esc($shipment['courier'] ?? '-') ?></p>
                    <p><strong>Resi:</strong> <?= esc($shipment['tracking_number'] ?? '-') ?></p>
                    <p><strong>Status:</strong> <?= esc($shipment['shipment_status'] ?? '-') ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<a href="/orders" class="btn btn-outline-secondary mt-3">Kembali</a>

<?= $this->endSection() ?>

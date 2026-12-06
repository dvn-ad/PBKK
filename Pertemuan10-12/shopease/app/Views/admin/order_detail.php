<?= $this->extend('layouts/admin_main') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5>Pesanan #<?= esc($order['order_number']) ?></h5>
                <p><strong>Pelanggan:</strong> <?= esc($order['user_name'] ?? '-') ?></p>
                <p><strong>Tanggal:</strong> <?= esc($order['order_date']) ?></p>
                <p><strong>Status:</strong> <span class="badge bg-info"><?= esc($order['order_status']) ?></span></p>
                <p><strong>Total:</strong> Rp <?= number_format($order['total'], 0, ',', '.') ?></p>
            </div>
        </div>
        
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
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5>Pembayaran</h5>
                <?php if ($payment): ?>
                    <p><strong>Metode:</strong> <?= esc($payment['method']) ?></p>
                    <p><strong>Jumlah:</strong> Rp <?= number_format($payment['amount'], 0, ',', '.') ?></p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-<?= $payment['payment_status'] === 'verified' ? 'success' : ($payment['payment_status'] === 'rejected' ? 'danger' : 'warning') ?>">
                            <?= esc(ucfirst($payment['payment_status'])) ?>
                        </span>
                    </p>
                    <?php if ($payment['proof_file']): ?>
                        <img src="/<?= esc($payment['proof_file']) ?>" class="img-fluid mt-2" alt="Bukti" style="max-height: 200px;">
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-muted">Belum ada pembayaran.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<a href="/admin/orders" class="btn btn-outline-secondary">Kembali</a>

<?= $this->endSection() ?>

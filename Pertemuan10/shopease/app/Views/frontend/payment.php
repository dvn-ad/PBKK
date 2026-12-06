<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Pembayaran Pesanan #<?= esc($order['order_number']) ?></h3>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Detail Pesanan</h5>
                <p><strong>Tanggal:</strong> <?= esc($order['order_date']) ?></p>
                <p><strong>Status:</strong> <span class="badge bg-info"><?= esc($order['order_status']) ?></span></p>
                <p><strong>Status Pembayaran:</strong> 
                    <span class="badge bg-<?= $payment['payment_status'] === 'verified' ? 'success' : ($payment['payment_status'] === 'rejected' ? 'danger' : 'warning') ?>">
                        <?= esc(ucfirst($payment['payment_status'])) ?>
                    </span>
                </p>
                
                <h6>Rincian Item:</h6>
                <ul class="list-group list-group-flush">
                    <?php foreach ($items as $item): ?>
                        <li class="list-group-item">
                            <?= esc($item['product_name']) ?> x<?= $item['quantity'] ?> - 
                            Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="fw-bold text-end">Total: Rp <?= number_format($order['total'], 0, ',', '.') ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Upload Bukti Pembayaran</h5>
                <p class="text-muted">Transfer ke rekening toko dan upload bukti transfer.</p>
                
                <?php if ($payment['payment_status'] === 'submitted'): ?>
                    <div class="alert alert-info">Bukti pembayaran telah diunggah. Menunggu verifikasi admin.</div>
                <?php elseif ($payment['payment_status'] === 'verified'): ?>
                    <div class="alert alert-success">Pembayaran telah diverifikasi!</div>
                <?php elseif ($payment['payment_status'] === 'rejected'): ?>
                    <div class="alert alert-danger">Bukti pembayaran ditolak. Silakan upload ulang.</div>
                <?php else: ?>
                    <form action="/checkout/payment/upload" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <div class="mb-3">
                            <label class="form-label">Bukti Transfer (Foto/Screenshot)</label>
                            <input type="file" name="proof_file" class="form-control" accept="image/*" required>
                            <div class="form-text">Format: JPG, PNG. Maksimal 2MB.</div>
                        </div>
                        <button type="submit" class="btn btn-primary">Upload Bukti</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<a href="/orders" class="btn btn-outline-secondary mt-3">Kembali ke Riwayat</a>

<?= $this->endSection() ?>

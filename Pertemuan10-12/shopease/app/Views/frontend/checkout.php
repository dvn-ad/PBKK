<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Checkout</h3>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Alamat Pengiriman</h5>
                <form action="/checkout" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Pilih Alamat</label>
                        <select name="address_id" class="form-select" required>
                            <option value="">-- Pilih Alamat --</option>
                            <?php foreach ($addresses as $addr): ?>
                                <option value="<?= $addr['id'] ?>">
                                    <?= esc($addr['recipient_name']) ?> - <?= esc($addr['address']) ?>, <?= esc($addr['city']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (empty($addresses)): ?>
                            <div class="alert alert-info">Belum ada alamat. Silakan tambah alamat di profil.</div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan Pesanan</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Buat Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Ringkasan Pesanan</h5>
                <ul class="list-group list-group-flush">
                    <?php foreach ($items as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><?= esc($item['name']) ?> x<?= $item['quantity'] ?></span>
                            <span>Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></span>
                        </li>
                    <?php endforeach; ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center fw-bold">
                        <span>Subtotal</span>
                        <span>Rp <?= number_format(array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items)), 0, ',', '.') ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Ongkir</span>
                        <span>Rp 15.000</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center fw-primary">
                        <span>Total</span>
                        <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

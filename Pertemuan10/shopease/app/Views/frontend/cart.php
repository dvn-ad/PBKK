<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Keranjang Belanja</h3>

<?php if (empty($items)): ?>
    <div class="text-center py-4">
        <div class="display-4 text-muted"><i class="bi bi-cart-x"></i></div>
        <p>Keranjang Anda kosong.</p>
        <a href="/katalog" class="btn btn-primary">Mulai Belanja</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Subtotal</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= esc($item['name']) ?></td>
                        <td class="text-center">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                        <td class="text-center">
                            <form action="/cart/update" method="POST" class="d-flex align-items-center">
                                <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" class="form-control form-control-sm" style="width: 60px;">
                                <button type="submit" class="btn btn-sm btn-outline-secondary ms-2">Update</button>
                            </form>
                        </td>
                        <td class="text-end">Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                        <td class="text-center">
                            <form action="/cart/remove" method="POST" class="d-inline">
                                <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus dari keranjang?')"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="row mt-3">
        <div class="col-md-6 text-end">
            <h4>Total: Rp <?= number_format($total, 0, ',', '.') ?></h4>
        </div>
        <div class="col-md-6 text-end">
            <?php if (session()->get('isLoggedIn')): ?>
                <a href="/checkout" class="btn btn-success btn-lg w-100">Lanjutkan Checkout</a>
            <?php else: ?>
                <a href="/login" class="btn btn-primary btn-lg w-100">Login untuk Checkout</a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

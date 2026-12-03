<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h4 mb-1">Keranjang Belanja</h1>
        <p class="section-sub mb-0">Periksa kembali produk dan jumlah sebelum checkout.</p>
    </div>
    <a href="<?= base_url('katalog') ?>" class="btn btn-outline-secondary btn-sm">&larr; Lanjut Belanja</a>
</div>

<?php if ($items === []): ?>
    <div class="card-soft p-5 text-center">
        <div class="display-5 mb-2">&#128722;</div>
        <h2 class="h5 fw-bold">Keranjang masih kosong</h2>
        <p class="text-muted mb-3">Yuk, pilih produk favoritmu di katalog.</p>
        <a href="<?= base_url('katalog') ?>" class="btn btn-brand">Mulai Belanja</a>
    </div>
<?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-soft overflow-hidden">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 cart-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center" style="width:140px">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                                <th style="width:56px"></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?= gambar_produk($item['gambar']) ?>" class="cart-thumb" alt="<?= esc($item['nama']) ?>">
                                        <div>
                                            <a href="<?= base_url('produk/' . $item['slug']) ?>" class="fw-semibold text-dark d-block">
                                                <?= esc($item['nama']) ?>
                                            </a>
                                            <span class="small text-muted">Stok tersedia: <?= esc($item['stok']) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end small"><?= rupiah($item['harga']) ?></td>
                                <td>
                                    <form method="post" action="<?= base_url('keranjang/update/' . $item['id']) ?>" class="d-flex gap-1">
                                        <?= csrf_field() ?>
                                        <input type="number" name="qty" class="form-control form-control-sm text-center"
                                               value="<?= esc($item['qty']) ?>" min="1" max="<?= esc($item['stok']) ?>">
                                        <button class="btn btn-sm btn-outline-secondary" title="Perbarui jumlah">&#10003;</button>
                                    </form>
                                </td>
                                <td class="text-end fw-semibold"><?= rupiah($item['subtotal']) ?></td>
                                <td class="text-end">
                                    <form method="post" action="<?= base_url('keranjang/hapus/' . $item['id']) ?>"
                                          onsubmit="return confirm('Hapus produk ini dari keranjang?');">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-outline-danger" title="Hapus">&times;</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-soft p-4 summary-card">
                <h2 class="h6 fw-bold mb-3">Ringkasan Belanja</h2>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Jumlah item</span>
                    <span><?= esc(array_sum(array_column($items, 'qty'))) ?> barang</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span><?= rupiah($total) ?></span>
                </div>
                <div class="d-flex justify-content-between small mb-3">
                    <span class="text-muted">Pengiriman</span>
                    <span class="text-success">Gratis</span>
                </div>
                <div class="border-top pt-3 d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-semibold">Total</span>
                    <span class="h5 fw-bold text-primary mb-0"><?= rupiah($total) ?></span>
                </div>
                <a href="<?= base_url('checkout') ?>" class="btn btn-brand w-100 py-2">Lanjut ke Checkout &rarr;</a>
                <p class="small text-muted text-center mt-3 mb-0">Pembayaran dilakukan setelah pesanan dibuat.</p>
            </div>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

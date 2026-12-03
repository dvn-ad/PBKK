<?php
$stok = (int) $p['stok'];
$user = $currentUser ?? session('user');
?>
<div class="col">
    <div class="card product-card h-100">
        <a href="<?= base_url('produk/' . $p['slug']) ?>" class="product-thumb-wrap">
            <img src="<?= gambar_produk($p['gambar'] ?? null) ?>" class="product-thumb" alt="<?= esc($p['nama']) ?>">
            <?php if ($stok <= 0): ?>
                <span class="product-flag bg-danger">Stok Habis</span>
            <?php elseif ($stok <= 5): ?>
                <span class="product-flag bg-warning text-dark">Stok Terbatas</span>
            <?php endif; ?>
        </a>
        <div class="card-body d-flex flex-column">
            <div class="product-cat"><?= esc($p['kategori_nama'] ?? 'Umum') ?></div>
            <a href="<?= base_url('produk/' . $p['slug']) ?>" class="product-name"><?= esc($p['nama']) ?></a>
            <div class="product-desc"><?= esc(potong_teks($p['deskripsi'] ?? '', 72)) ?></div>
            <div class="mt-auto">
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <div class="product-price"><?= rupiah($p['harga']) ?></div>
                    <div class="product-stock <?= $stok <= 5 ? 'low' : '' ?>">Stok <?= esc($stok) ?></div>
                </div>
                <?php if ($user): ?>
                    <form method="post" action="<?= base_url('keranjang/tambah') ?>" class="mt-3">
                        <?= csrf_field() ?>
                        <input type="hidden" name="produk_id" value="<?= esc($p['id']) ?>">
                        <input type="hidden" name="qty" value="1">
                        <button class="btn btn-brand btn-sm w-100" <?= $stok <= 0 ? 'disabled' : '' ?>>
                            &#128722; Tambah ke Keranjang
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-secondary btn-sm w-100 mt-3">
                        Masuk untuk Membeli
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

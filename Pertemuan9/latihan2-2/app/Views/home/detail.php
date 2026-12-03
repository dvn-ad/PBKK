<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $stok = (int) $produk['stok']; $user = $currentUser ?? session('user'); ?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Katalog</a></li>
        <li class="breadcrumb-item">
            <a href="<?= base_url('kategori/' . $produk['kategori_slug']) ?>"><?= esc($produk['kategori_nama']) ?></a>
        </li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($produk['nama']) ?></li>
    </ol>
</nav>

<div class="card-soft p-3 p-lg-4 mb-4">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="detail-image-wrap">
                <img src="<?= gambar_produk($produk['gambar']) ?>" alt="<?= esc($produk['nama']) ?>" class="detail-image">
            </div>
        </div>
        <div class="col-lg-6">
            <span class="badge badge-soft mb-2"><?= esc($produk['kategori_nama']) ?></span>
            <h1 class="h3 fw-bold mb-2"><?= esc($produk['nama']) ?></h1>
            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                <div class="detail-price"><?= rupiah($produk['harga']) ?></div>
                <?php if ($stok > 5): ?>
                    <span class="badge text-bg-success">Stok tersedia: <?= esc($stok) ?></span>
                <?php elseif ($stok > 0): ?>
                    <span class="badge text-bg-warning">Stok terbatas: <?= esc($stok) ?></span>
                <?php else: ?>
                    <span class="badge text-bg-danger">Stok habis</span>
                <?php endif; ?>
            </div>

            <p class="text-muted"><?= nl2br(esc($produk['deskripsi'])) ?></p>

            <div class="border-top pt-3 mt-3">
                <?php if ($user): ?>
                    <form method="post" action="<?= base_url('keranjang/tambah') ?>" class="row g-2 align-items-end">
                        <?= csrf_field() ?>
                        <input type="hidden" name="produk_id" value="<?= esc($produk['id']) ?>">
                        <div class="col-auto">
                            <label class="form-label mb-1" for="qty">Jumlah</label>
                            <input type="number" id="qty" name="qty" class="form-control" value="1"
                                   min="1" max="<?= esc($stok) ?>" style="width:110px" <?= $stok <= 0 ? 'disabled' : '' ?>>
                        </div>
                        <div class="col-auto">
                            <button class="btn btn-brand px-4 py-2" <?= $stok <= 0 ? 'disabled' : '' ?>>
                                &#128722; Tambah ke Keranjang
                            </button>
                        </div>
                        <div class="col-auto">
                            <a href="<?= base_url('keranjang') ?>" class="btn btn-outline-secondary py-2">Lihat Keranjang</a>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="alert alert-light border mb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span class="small mb-0">Masuk terlebih dahulu untuk menambahkan produk ke keranjang.</span>
                        <a href="<?= base_url('login') ?>" class="btn btn-brand btn-sm">Masuk Sekarang</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if ($terkait !== []): ?>
    <h2 class="h5 fw-bold mb-3">Produk Terkait</h2>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
        <?php foreach ($terkait as $p): ?>
            <?= view('partials/product_card', ['p' => $p]) ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

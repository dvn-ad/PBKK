<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="hero hero-store mb-4">
    <span class="hero-badge">&#10024; Belanja Elektronik Terpercaya</span>
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <h1 class="h2 mb-2">Temukan Gadget dan Perangkat Favoritmu</h1>
            <p class="lead mb-0">Laptop, smartphone, aksesoris, dan audio pilihan dengan harga terbaik. Belanja mudah, pesanan diproses cepat.</p>
        </div>
        <div class="col-lg-4">
            <div class="row g-2">
                <div class="col-6">
                    <div class="info-tile">
                        <div class="k">Produk</div>
                        <div class="v"><?= esc(count($produk)) ?> tersedia</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="info-tile">
                        <div class="k">Kategori</div>
                        <div class="v"><?= esc(count($kategoriList)) ?> pilihan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h4 mb-1">
            <?= $kategoriAktif ? 'Kategori ' . esc($kategoriAktif['nama']) : 'Katalog Produk' ?>
        </h1>
        <p class="section-sub mb-0">
            <?= $q !== '' ? 'Hasil pencarian untuk "' . esc($q) . '"' : 'Pilih produk yang kamu butuhkan.' ?>
            &middot; <?= esc(count($produk)) ?> produk ditemukan
        </p>
    </div>
    <form method="get" action="<?= base_url('katalog') ?>" class="d-flex gap-2">
        <input type="search" name="q" value="<?= esc($q) ?>" class="form-control form-control-sm"
               placeholder="Cari produk..." aria-label="Cari produk" style="min-width:220px">
        <?php if ($kategoriAktif): ?>
            <input type="hidden" name="kategori" value="<?= esc($kategoriAktif['slug']) ?>">
        <?php endif; ?>
        <button class="btn btn-brand btn-sm px-3">Cari</button>
    </form>
</div>

<div class="category-pills mb-4">
    <a href="<?= base_url('katalog' . ($q !== '' ? '?q=' . urlencode($q) : '')) ?>"
       class="category-pill <?= $kategoriAktif === null ? 'active' : '' ?>">Semua</a>
    <?php foreach ($kategoriList as $kat): ?>
        <a href="<?= base_url('kategori/' . $kat['slug'] . ($q !== '' ? '?q=' . urlencode($q) : '')) ?>"
           class="category-pill <?= ($kategoriAktif['id'] ?? null) === $kat['id'] ? 'active' : '' ?>">
            <?= esc($kat['nama']) ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if ($produk === []): ?>
    <div class="card-soft p-5 text-center">
        <div class="display-5 mb-2">&#128269;</div>
        <h2 class="h5 fw-bold">Produk tidak ditemukan</h2>
        <p class="text-muted mb-3">Coba kata kunci lain atau lihat seluruh kategori yang tersedia.</p>
        <a href="<?= base_url('katalog') ?>" class="btn btn-brand">Lihat Semua Produk</a>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3">
        <?php foreach ($produk as $p): ?>
            <?= view('partials/product_card', ['p' => $p]) ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

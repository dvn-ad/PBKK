<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-12">
        <div class="bg-light p-4 rounded text-center">
            <h2>Selamat Datang di ShopEase</h2>
            <p class="lead">Toko online terpercaya untuk kebutuhan belanja Anda.</p>
            <?php if (!session()->get('isLoggedIn')): ?>
                <a href="/login" class="btn btn-primary btn-lg">Mulai Belanja</a>
            <?php else: ?>
                <a href="/katalog" class="btn btn-primary btn-lg">Lihat Katalog</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<h3>Produk Unggulan</h3>
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
    <?php foreach ($featured as $product): ?>
        <div class="col">
            <div class="card product-card h-100">
                <?php if ($product['image']): ?>
                    <img src="/<?= esc($product['image']) ?>" class="product-img card-img-top" alt="<?= esc($product['name']) ?>">
                <?php else: ?>
                    <div class="product-img bg-secondary text-white d-flex align-items-center justify-content-center">
                        <i class="bi bi-box" style="font-size: 3rem;"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?= esc($product['name']) ?></h5>
                    <p class="card-text text-truncate"><?= esc($product['description']) ?></p>
                    <p class="fw-bold text-primary">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
                    <a href="/produk/<?= esc($product['slug']) ?>" class="btn btn-outline-primary w-100">Detail</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>

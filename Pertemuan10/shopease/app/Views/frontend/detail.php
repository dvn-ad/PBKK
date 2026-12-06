<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-6 mb-4">
        <?php if ($product['image']): ?>
            <img src="/<?= esc($product['image']) ?>" class="img-fluid rounded" alt="<?= esc($product['name']) ?>">
        <?php else: ?>
            <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="height: 400px;">
                <i class="bi bi-box" style="font-size: 6rem;"></i>
            </div>
        <?php endif; ?>
    </div>
    <div class="col-md-6">
        <h2><?= esc($product['name']) ?></h2>
        <p class="text-muted small">Kategori: <a href="/kategori/<?= esc($currentCategory['slug'] ?? $product['slug'] ?? '') ?>"><?= esc($product['category_name'] ?? '-') ?></a></p>
        <h3 class="text-primary">Rp <?= number_format($product['price'], 0, ',', '.') ?></h3>
        <p><?= esc($product['description']) ?></p>
        
        <?php if (session()->get('isLoggedIn')): ?>
            <?php if ($product['stock'] > 0): ?>
                <form action="/cart/add" method="POST" class="d-flex gap-2">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>" class="form-control" style="width: 80px;">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                    </button>
                </form>
            <?php else: ?>
                <button class="btn btn-danger disabled" style="width: 100%;">Stok Habis</button>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-info">
                Silakan <a href="/login">login</a> untuk menambah ke keranjang.
            </div>
        <?php endif; ?>

        <div class="mt-3">
            <a href="/katalog" class="btn btn-outline-secondary">Kembali ke Katalog</a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

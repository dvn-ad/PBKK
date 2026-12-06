<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Katalog Produk</h3>

<div class="row mb-3">
    <div class="col-md-4">
        <form method="GET" action="/katalog" class="d-flex">
            <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="<?= esc($search ?? '') ?>">
            <button class="btn btn-primary ms-2" type="submit">Cari</button>
        </form>
    </div>
    <div class="col-md-4">
        <select name="category" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($category ?? null) == $cat['id'] ? 'selected' : '' ?>>
                    <?= esc($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="hidden" name="search" value="<?= esc($search ?? '') ?>">
    </div>
    <div class="col-md-4 text-end">
        <a href="/katalog" class="btn btn-outline-secondary">Reset</a>
    </div>
</div>

<?php if (empty($products)): ?>
    <div class="text-center py-4">
        <p>Tidak ada produk yang tersedia.</p>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
        <?php foreach ($products as $product): ?>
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
                        <p class="card-text text-truncate text-muted small"><?= esc($product['description']) ?></p>
                        <p class="fw-bold text-primary mb-2">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
                        <span class="badge bg-<?= $product['stock'] > 0 ? 'success' : 'danger' ?>">
                            Stok: <?= $product['stock'] ?>
                        </span>
                        <a href="/produk/<?= esc($product['slug']) ?>" class="btn btn-primary mt-2 w-100">Detail</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="mt-3">
        <?php // Pagination temporarily disabled for debugging ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

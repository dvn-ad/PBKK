<?php
$user  = $currentUser ?? session('user');
$path  = uri_string();
$cartCount = $cartCount ?? 0;
$is = static fn (string $p): string => $path === $p ? 'active' : '';
$isPrefix = static fn (string $p): string => $p !== '' && str_starts_with($path, $p) ? 'active' : '';
$isAdmin = $user && ($user['role'] ?? '') === 'admin';
?>
<aside class="sidebar">
    <a class="sidebar-brand" href="<?= base_url('/') ?>">
        <span class="brand-mark">&#128722;</span>
        <span>Toko <span style="color:#a78bfa">Online</span></span>
    </a>

    <div class="sidebar-section">Toko</div>
    <nav class="sidebar-nav">
        <a class="<?= $is('') ?: $is('katalog') ?>" href="<?= base_url('/') ?>">
            <span class="ico">&#127968;</span> Katalog Produk
        </a>
        <?php if ($user): ?>
            <a class="<?= $isPrefix('keranjang') ?>" href="<?= base_url('keranjang') ?>">
                <span class="ico">&#128722;</span> Keranjang
                <?php if ($cartCount > 0): ?><span class="cart-pill"><?= esc($cartCount) ?></span><?php endif; ?>
            </a>
            <a class="<?= $isPrefix('invoice') ?>" href="<?= base_url('invoice') ?>">
                <span class="ico">&#129534;</span> Invoice Saya
            </a>
        <?php endif; ?>
    </nav>

    <?php if ($isAdmin): ?>
        <div class="sidebar-section">Administrator</div>
        <nav class="sidebar-nav">
            <a class="<?= $path === 'admin' || $path === 'admin/' ? 'active' : '' ?>" href="<?= base_url('admin') ?>">
                <span class="ico">&#128202;</span> Dashboard
            </a>
            <a class="<?= $isPrefix('admin/produk') ?>" href="<?= base_url('admin/produk') ?>">
                <span class="ico">&#128230;</span> Produk
            </a>
            <a class="<?= $isPrefix('admin/kategori') ?>" href="<?= base_url('admin/kategori') ?>">
                <span class="ico">&#127991;</span> Kategori
            </a>
            <a class="<?= $isPrefix('admin/stok') ?>" href="<?= base_url('admin/stok') ?>">
                <span class="ico">&#128200;</span> Manajemen Stok
            </a>
            <a class="<?= $isPrefix('admin/pesanan') ?>" href="<?= base_url('admin/pesanan') ?>">
                <span class="ico">&#128179;</span> Pesanan
            </a>
        </nav>
    <?php endif; ?>

    <div class="sidebar-section">Akun</div>
    <nav class="sidebar-nav">
        <?php if ($user): ?>
            <a href="<?= base_url('logout') ?>"><span class="ico">&#128274;</span> Logout</a>
        <?php else: ?>
            <a class="<?= $is('login') ?>" href="<?= base_url('login') ?>"><span class="ico">&#128274;</span> Masuk</a>
            <a class="<?= $is('register') ?>" href="<?= base_url('register') ?>"><span class="ico">&#128100;</span> Daftar Akun</a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-foot">
        Framework CodeIgniter 4 &middot; PHP <?= esc(PHP_VERSION) ?>
    </div>
</aside>

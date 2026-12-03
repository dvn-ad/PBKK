<?php $user = $currentUser ?? session('user'); ?>
<header class="topbar">
    <div>
        <div class="topbar-title"><?= esc($title ?? 'Katalog Produk') ?></div>
        <div class="topbar-sub">PBKK-C &middot; Davin Adiputra Suryolaksana &middot; 5025241220</div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <?php if ($user): ?>
            <?php if (($user['role'] ?? '') === 'admin'): ?>
                <a href="<?= base_url('admin') ?>" class="badge text-bg-dark d-none d-md-inline-flex text-decoration-none">Admin</a>
            <?php endif; ?>
            <a href="<?= base_url('keranjang') ?>" class="btn btn-sm btn-outline-secondary position-relative d-none d-sm-inline-flex">
                &#128722; Keranjang
                <?php if (($cartCount ?? 0) > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-danger"><?= esc($cartCount) ?></span>
                <?php endif; ?>
            </a>
            <div class="user-chip">
                <span class="avatar"><?= esc(strtoupper(substr($user['name'], 0, 1))) ?></span>
                <span class="d-none d-sm-inline"><?= esc($user['name']) ?></span>
            </div>
            <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-outline-secondary">Logout</a>
        <?php else: ?>
            <a href="<?= base_url('register') ?>" class="btn btn-sm btn-outline-secondary d-none d-sm-inline-flex">Daftar</a>
            <a href="<?= base_url('login') ?>" class="btn btn-sm btn-brand">Masuk</a>
        <?php endif; ?>
    </div>
</header>

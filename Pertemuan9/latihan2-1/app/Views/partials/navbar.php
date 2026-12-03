<?php $user = session('user'); ?>
<header class="topbar">
    <div>
        <div class="topbar-title"><?= esc($title ?? 'Beranda') ?></div>
        <div class="topbar-sub">SIAKAD &middot; Davin Adiputra Suryolaksana &middot; 5025241220 &middot; PBKK-C</div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <?php if ($user): ?>
            <div class="user-chip">
                <span class="avatar"><?= esc(strtoupper(substr($user['name'], 0, 1))) ?></span>
                <span class="d-none d-sm-inline">
                    <?= esc($user['name']) ?>
                    <span class="text-muted small">&middot; <?= esc(label_role($user['role'])) ?></span>
                </span>
            </div>
            <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-outline-secondary">Logout</a>
        <?php else: ?>
            <a href="<?= base_url('login') ?>" class="btn btn-sm btn-brand">Login</a>
        <?php endif; ?>
    </div>
</header>

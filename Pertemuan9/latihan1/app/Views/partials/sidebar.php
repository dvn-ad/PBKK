<?php
$user = session('user');
$path = uri_string();
$is = static fn (string $p): string => $path === $p ? 'active' : '';
?>
<aside class="sidebar">
    <a class="sidebar-brand" href="<?= base_url('/') ?>">
        <span class="brand-mark">&#127891;</span>
        <span>PBKK <span style="color:#a78bfa">Latihan 1</span></span>
    </a>

    <div class="sidebar-section">Navigasi Publik</div>
    <nav class="sidebar-nav">
        <a class="<?= $is('') ?>" href="<?= base_url('/') ?>"><span class="ico">&#127968;</span> Beranda / Biodata</a>
        <a class="<?= $is('about') ?>" href="<?= base_url('about') ?>"><span class="ico">&#8505;</span> Tentang Aplikasi</a>
        <a class="<?= $is('contact') ?>" href="<?= base_url('contact') ?>"><span class="ico">&#9993;</span> Hubungi Kami</a>
    </nav>

    <div class="sidebar-section">Area Administrator</div>
    <nav class="sidebar-nav">
        <?php if ($user): ?>
            <a class="<?= $is('dashboard') ?>" href="<?= base_url('dashboard') ?>"><span class="ico">&#128202;</span> Dashboard</a>
            <a class="<?= $is('mahasiswa') ?>" href="<?= base_url('mahasiswa') ?>"><span class="ico">&#128218;</span> Data Mahasiswa</a>
            <a class="<?= $is('mahasiswa/create') ?>" href="<?= base_url('mahasiswa/create') ?>"><span class="ico">&#10133;</span> Tambah Mahasiswa</a>
            <a href="<?= base_url('logout') ?>"><span class="ico">&#128274;</span> Logout</a>
        <?php else: ?>
            <a class="<?= $is('login') ?>" href="<?= base_url('login') ?>"><span class="ico">&#128274;</span> Login Administrator</a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-foot">
        Framework CodeIgniter 4 &middot; PHP <?= esc(PHP_VERSION) ?>
    </div>
</aside>

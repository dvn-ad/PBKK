<?php
$user  = session('user');
$path  = uri_string();
$aktif = static function (string $p) use ($path): string {
    if ($p === '') {
        return $path === '' ? 'active' : '';
    }

    return ($path === $p || str_starts_with($path, $p . '/')) ? 'active' : '';
};
?>
<aside class="sidebar">
    <a class="sidebar-brand" href="<?= base_url('/') ?>">
        <span class="brand-mark">&#127891;</span>
        <span>SIAKAD <small>Institut Teknologi Sepuluh Nopember</small></span>
    </a>

    <?php if ($user): ?>
        <div class="sidebar-section">Utama</div>
        <nav class="sidebar-nav">
            <a class="<?= $path === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>"><span class="ico">&#128202;</span> Dashboard</a>
        </nav>

        <?php if (($user['role'] ?? '') === 'admin'): ?>
            <div class="sidebar-section">Data Master</div>
            <nav class="sidebar-nav">
                <a class="<?= $aktif('jurusan') ?>" href="<?= base_url('jurusan') ?>"><span class="ico">&#127963;</span> Jurusan</a>
                <a class="<?= $aktif('prodi') ?>" href="<?= base_url('prodi') ?>"><span class="ico">&#127979;</span> Program Studi</a>
                <a class="<?= $aktif('mata-kuliah') ?>" href="<?= base_url('mata-kuliah') ?>"><span class="ico">&#128218;</span> Mata Kuliah</a>
                <a class="<?= $aktif('mahasiswa') ?>" href="<?= base_url('mahasiswa') ?>"><span class="ico">&#127891;</span> Mahasiswa</a>
                <a class="<?= $aktif('dosen') ?>" href="<?= base_url('dosen') ?>"><span class="ico">&#128104;&#8205;&#127979;</span> Dosen</a>
                <a class="<?= $aktif('tahun-akademik') ?>" href="<?= base_url('tahun-akademik') ?>"><span class="ico">&#128197;</span> Tahun Akademik</a>
                <a class="<?= $aktif('users') ?>" href="<?= base_url('users') ?>"><span class="ico">&#128100;</span> Pengguna</a>
            </nav>
        <?php endif; ?>

        <div class="sidebar-section">Akademik</div>
        <nav class="sidebar-nav">
            <a class="<?= $aktif('krs') ?>" href="<?= base_url('krs') ?>"><span class="ico">&#128203;</span> KRS</a>
            <a class="<?= $aktif('khs') ?>" href="<?= base_url('khs') ?>"><span class="ico">&#128209;</span> KHS</a>
            <?php if (in_array($user['role'] ?? '', ['admin', 'dosen'], true)): ?>
                <a class="<?= $aktif('nilai') ?>" href="<?= base_url('nilai') ?>"><span class="ico">&#9999;</span> Input Nilai</a>
            <?php endif; ?>
            <a class="<?= $aktif('transkrip') ?>" href="<?= base_url('transkrip') ?>"><span class="ico">&#128196;</span> Transkrip</a>
        </nav>

        <div class="sidebar-section">Konten</div>
        <nav class="sidebar-nav">
            <a class="<?= $aktif('identitas') ?>" href="<?= base_url('identitas') ?>"><span class="ico">&#127968;</span> Identitas Kampus</a>
            <a class="<?= $aktif('tentang') ?>" href="<?= base_url('tentang') ?>"><span class="ico">&#8505;</span> Tentang Kampus</a>
            <a class="<?= $aktif('informasi') ?>" href="<?= base_url('informasi') ?>"><span class="ico">&#128226;</span> Informasi Kampus</a>
            <a class="<?= $aktif('kontak') ?>" href="<?= base_url('kontak') ?>"><span class="ico">&#9993;</span> Hubungi Kami</a>
        </nav>

        <div class="sidebar-section">Akun</div>
        <nav class="sidebar-nav">
            <a class="<?= $aktif('profil') ?>" href="<?= base_url('profil') ?>"><span class="ico">&#9881;</span> Profil &amp; Password</a>
            <a href="<?= base_url('logout') ?>"><span class="ico">&#128274;</span> Logout</a>
        </nav>
    <?php else: ?>
        <div class="sidebar-section">Informasi Publik</div>
        <nav class="sidebar-nav">
            <a class="<?= $aktif('identitas') ?>" href="<?= base_url('identitas') ?>"><span class="ico">&#127968;</span> Identitas Kampus</a>
            <a class="<?= $aktif('tentang') ?>" href="<?= base_url('tentang') ?>"><span class="ico">&#8505;</span> Tentang Kampus</a>
            <a class="<?= $aktif('informasi') ?>" href="<?= base_url('informasi') ?>"><span class="ico">&#128226;</span> Informasi Kampus</a>
            <a class="<?= $aktif('kontak') ?>" href="<?= base_url('kontak') ?>"><span class="ico">&#9993;</span> Hubungi Kami</a>
        </nav>
        <div class="sidebar-section">Akun</div>
        <nav class="sidebar-nav">
            <a class="<?= $aktif('login') ?>" href="<?= base_url('login') ?>"><span class="ico">&#128274;</span> Login SIAKAD</a>
        </nav>
    <?php endif; ?>

    <div class="sidebar-foot">
        SIAKAD &middot; CodeIgniter 4<br>
        PBKK-C &middot; 5025241220
    </div>
</aside>

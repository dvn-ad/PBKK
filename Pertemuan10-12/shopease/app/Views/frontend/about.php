<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Tentang Kami</h3>
<div class="row">
    <div class="col-md-8">
        <p>ShopEase adalah aplikasi toko online yang dibangun menggunakan CodeIgniter 4 sebagai bagian dari praktikum mata kuliah Web Framework.</p>
        <p>Fitur-fitur utama:</p>
        <ul>
            <li>Katalog produk dengan pencarian dan filter kategori</li>
            <li>Keranjang belanja dan checkout</li>
            <li>Pembayaran dengan upload bukti transfer</li>
            <li>Manajemen pesanan dan pelacakan pengiriman</li>
            <li>Dashboard admin untuk manajemen katalog, pesanan, dan pembayaran</li>
            <li>Role-based access control (admin, operator, customer)</li>
        </ul>
    </div>
</div>

<?= $this->endSection() ?>

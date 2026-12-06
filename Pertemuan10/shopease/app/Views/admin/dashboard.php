<?= $this->extend('layouts/admin_main') ?>
<?= $this->section('content') ?>

<div class="row row-cols-2 row-cols-md-4 g-3">
    <div class="col">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5>Total Pesanan</h5>
                <h2><?= $stats['total_orders'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5>Pending</h5>
                <h2><?= $stats['pending'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h5>Proses</h5>
                <h2><?= $stats['processing'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5>Selesai</h5>
                <h2><?= $stats['completed'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Total Produk</h5>
                <h2><?= $stats['total_products'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Total Pelanggan</h5>
                <h2><?= $stats['total_customers'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

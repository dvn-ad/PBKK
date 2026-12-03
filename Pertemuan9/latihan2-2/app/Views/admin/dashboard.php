<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h4 mb-1">Dashboard Administrator</h1>
        <p class="section-sub mb-0">Ringkasan performa toko dan aktivitas pesanan.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/produk/create') ?>" class="btn btn-brand btn-sm">+ Tambah Produk</a>
        <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-outline-secondary btn-sm">Kelola Pesanan</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon">&#128230;</div>
            <div class="stat-value"><?= esc($totalProduk) ?></div>
            <div class="stat-label">Total Produk &middot; <?= esc($totalKategori) ?> kategori</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#ecfeff;color:#0891b2">&#128179;</div>
            <div class="stat-value"><?= esc($totalPesanan) ?></div>
            <div class="stat-label">Total Pesanan Masuk</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#ecfdf5;color:#059669">&#128176;</div>
            <div class="stat-value fs-4"><?= rupiah($pendapatan) ?></div>
            <div class="stat-label">Pendapatan Terverifikasi</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7;color:#d97706">&#128100;</div>
            <div class="stat-value"><?= esc($totalUser) ?></div>
            <div class="stat-label">Pelanggan Terdaftar</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-soft p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Pesanan Terbaru</h2>
                <a href="<?= base_url('admin/pesanan') ?>" class="small">Lihat semua &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr><th>Invoice</th><th>Pemesan</th><th class="text-end">Total</th><th class="text-center">Status</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($pesananTerbaru as $row): ?>
                        <tr>
                            <td>
                                <a href="<?= base_url('admin/pesanan/detail/' . $row['id']) ?>" class="fw-semibold">
                                    <?= esc($row['kode_invoice']) ?>
                                </a>
                                <div class="small text-muted"><?= tanggal_indo($row['created_at']) ?></div>
                            </td>
                            <td class="small"><?= esc($row['nama_user'] ?? '-') ?></td>
                            <td class="text-end small fw-semibold"><?= rupiah($row['total']) ?></td>
                            <td class="text-center"><?= status_badge($row['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($pesananTerbaru === []): ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-soft p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Stok Menipis</h2>
                <a href="<?= base_url('admin/stok') ?>" class="small">Atur stok &rarr;</a>
            </div>
            <?php if ($stokMenipis === []): ?>
                <div class="text-center text-muted py-4 small">Semua stok produk masih aman.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Produk</th><th class="text-center">Stok</th></tr></thead>
                        <tbody>
                        <?php foreach ($stokMenipis as $row): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold small"><?= esc($row['nama']) ?></div>
                                    <div class="small text-muted"><?= esc($row['kategori_nama']) ?></div>
                                </td>
                                <td class="text-center">
                                    <span class="badge <?= (int) $row['stok'] <= 0 ? 'text-bg-danger' : 'text-bg-warning' ?>">
                                        <?= esc($row['stok']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

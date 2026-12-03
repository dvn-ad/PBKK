<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h4 mb-1">Kelola Produk</h1>
        <p class="section-sub mb-0">Tambah, ubah, dan hapus produk toko.</p>
    </div>
    <div class="d-flex gap-2">
        <form method="get" action="<?= base_url('admin/produk') ?>" class="d-flex gap-2">
            <input type="search" name="q" value="<?= esc($q) ?>" class="form-control form-control-sm" placeholder="Cari produk...">
            <button class="btn btn-outline-secondary btn-sm">Cari</button>
        </form>
        <a href="<?= base_url('admin/produk/create') ?>" class="btn btn-brand btn-sm">+ Tambah Produk</a>
    </div>
</div>

<div class="card-soft overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Stok</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($produk as $row): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="<?= gambar_produk($row['gambar']) ?>" class="table-thumb" alt="<?= esc($row['nama']) ?>">
                            <div>
                                <div class="fw-semibold"><?= esc($row['nama']) ?></div>
                                <div class="small text-muted"><?= esc($row['slug']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge badge-soft"><?= esc($row['kategori_nama'] ?? '-') ?></span></td>
                    <td class="text-end small fw-semibold"><?= rupiah($row['harga']) ?></td>
                    <td class="text-center">
                        <span class="badge <?= (int) $row['stok'] <= 5 ? 'text-bg-warning' : 'text-bg-success' ?>">
                            <?= esc($row['stok']) ?>
                        </span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="<?= base_url('admin/produk/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form method="post" action="<?= base_url('admin/produk/delete/' . $row['id']) ?>" class="d-inline"
                              onsubmit="return confirm('Hapus produk <?= esc($row['nama'], 'js') ?>? Tindakan ini tidak dapat dibatalkan.');">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($produk === []): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada produk yang cocok.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

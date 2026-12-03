<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h4 mb-1">Manajemen Stok</h1>
        <p class="section-sub mb-0">Perbarui stok semua produk dengan cepat dalam satu form.</p>
    </div>
    <a href="<?= base_url('admin/produk') ?>" class="btn btn-outline-secondary btn-sm">Kelola Produk</a>
</div>

<form method="post" action="<?= base_url('admin/stok/update') ?>">
    <?= csrf_field() ?>
    <div class="card-soft overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga</th>
                        <th class="text-center">Stok Saat Ini</th>
                        <th class="text-center" style="width:160px">Stok Baru</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($produk as $row): ?>
                    <tr class="<?= (int) $row['stok'] <= 5 ? 'table-warning' : '' ?>">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?= gambar_produk($row['gambar']) ?>" class="table-thumb" alt="<?= esc($row['nama']) ?>">
                                <div class="fw-semibold"><?= esc($row['nama']) ?></div>
                            </div>
                        </td>
                        <td><span class="badge badge-soft"><?= esc($row['kategori_nama'] ?? '-') ?></span></td>
                        <td class="text-end small"><?= rupiah($row['harga']) ?></td>
                        <td class="text-center">
                            <span class="badge <?= (int) $row['stok'] <= 5 ? 'text-bg-warning' : 'text-bg-success' ?>">
                                <?= esc($row['stok']) ?>
                            </span>
                        </td>
                        <td>
                            <input type="number" name="stok[<?= esc($row['id']) ?>]" class="form-control form-control-sm text-center"
                                   min="0" value="<?= esc($row['stok']) ?>" required>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-3">
        <span class="small text-muted">Baris kuning menandakan stok menipis (&le; 5 unit).</span>
        <button class="btn btn-brand px-4">Simpan Semua Stok</button>
    </div>
</form>
<?= $this->endSection() ?>

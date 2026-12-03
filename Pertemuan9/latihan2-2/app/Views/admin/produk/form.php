<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$edit = $produk !== null;
$nilaiKategori = old('kategori_id', $produk['kategori_id'] ?? '');
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h4 mb-1"><?= esc($title) ?></h1>
        <p class="section-sub mb-0"><?= $edit ? 'Perbarui informasi produk yang sudah ada.' : 'Tambahkan produk baru ke katalog toko.' ?></p>
    </div>
    <a href="<?= base_url('admin/produk') ?>" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
</div>

<div class="card-soft p-4">
    <form method="post" action="<?= esc($aksi) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="mb-3">
                    <label class="form-label" for="nama">Nama Produk</label>
                    <input type="text" id="nama" name="nama" class="form-control" required
                           value="<?= esc(old('nama', $produk['nama'] ?? '')) ?>">
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="kategori_id">Kategori</label>
                        <select id="kategori_id" name="kategori_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategoriList as $kat): ?>
                                <option value="<?= esc($kat['id']) ?>" <?= (string) $nilaiKategori === (string) $kat['id'] ? 'selected' : '' ?>>
                                    <?= esc($kat['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-3">
                        <label class="form-label" for="harga">Harga (Rp)</label>
                        <input type="number" id="harga" name="harga" class="form-control" min="1" step="100" required
                               value="<?= esc(old('harga', $produk['harga'] ?? '')) ?>">
                    </div>
                    <div class="col-sm-3">
                        <label class="form-label" for="stok">Stok</label>
                        <input type="number" id="stok" name="stok" class="form-control" min="0" required
                               value="<?= esc(old('stok', $produk['stok'] ?? '0')) ?>">
                    </div>
                </div>
                <div class="mt-3">
                    <label class="form-label" for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="6" class="form-control"><?= esc(old('deskripsi', $produk['deskripsi'] ?? '')) ?></textarea>
                </div>
            </div>
            <div class="col-lg-4">
                <label class="form-label" for="gambar">Gambar Produk</label>
                <div class="mb-2">
                    <?php if ($edit && ! empty($produk['gambar'])): ?>
                        <img src="<?= gambar_produk($produk['gambar']) ?>" class="upload-preview" alt="Gambar produk">
                    <?php else: ?>
                        <div class="empty-photo">Belum ada<br>gambar</div>
                    <?php endif; ?>
                </div>
                <input type="file" id="gambar" name="gambar" class="form-control" accept="image/jpeg,image/png,image/webp"
                       <?= $edit ? '' : 'required' ?>>
                <div class="form-text">
                    Format JPG, PNG, atau WEBP. Maksimal 2MB.
                    <?= $edit ? ' Biarkan kosong jika tidak ingin mengganti gambar.' : '' ?>
                </div>
                <?php if ($edit): ?>
                    <div class="alert alert-light border small mt-3 mb-0">
                        Slug saat ini: <code><?= esc($produk['slug']) ?></code>. Slug akan diperbarui otomatis bila nama berubah.
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="border-top mt-4 pt-3 d-flex gap-2">
            <button class="btn btn-brand px-4"><?= $edit ? 'Simpan Perubahan' : 'Simpan Produk' ?></button>
            <a href="<?= base_url('admin/produk') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

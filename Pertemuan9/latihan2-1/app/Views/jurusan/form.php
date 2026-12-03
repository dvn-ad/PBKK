<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $isEdit = $row !== null; ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1"><?= $isEdit ? 'Edit' : 'Tambah' ?> Jurusan</h1>
        <p class="section-sub mb-0">Kolom bertanda * wajib diisi.</p>
    </div>
    <a href="<?= base_url('jurusan') ?>" class="btn btn-outline-secondary">&larr; Kembali</a>
</div>

<div class="card-soft p-4">
    <form method="post" action="<?= $isEdit ? base_url('jurusan/update/' . $row['id']) : base_url('jurusan/store') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Kode Jurusan *</label>
                <input type="text" name="kode" class="form-control" maxlength="10" value="<?= esc(old('kode', $row['kode'] ?? '')) ?>" required>
                <div class="form-text">Contoh: JTI</div>
            </div>
            <div class="col-md-9">
                <label class="form-label">Nama Jurusan *</label>
                <input type="text" name="nama" class="form-control" maxlength="100" value="<?= esc(old('nama', $row['nama'] ?? '')) ?>" required>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-brand px-4"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data' ?></button>
                <a href="<?= base_url('jurusan') ?>" class="btn btn-light border">Batal</a>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

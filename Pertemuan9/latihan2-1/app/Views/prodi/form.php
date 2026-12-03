<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $isEdit = $row !== null; ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1"><?= $isEdit ? 'Edit' : 'Tambah' ?> Program Studi</h1>
        <p class="section-sub mb-0">Kolom bertanda * wajib diisi.</p>
    </div>
    <a href="<?= base_url('prodi') ?>" class="btn btn-outline-secondary">&larr; Kembali</a>
</div>

<div class="card-soft p-4">
    <form method="post" action="<?= $isEdit ? base_url('prodi/update/' . $row['id']) : base_url('prodi/store') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Jurusan *</label>
                <?php $jurusanId = (int) old('jurusan_id', $row['jurusan_id'] ?? 0); ?>
                <select name="jurusan_id" class="form-select" required>
                    <option value="">-- Pilih Jurusan --</option>
                    <?php foreach ($jurusan as $j): ?>
                        <option value="<?= esc($j['id']) ?>" <?= $jurusanId === (int) $j['id'] ? 'selected' : '' ?>><?= esc($j['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kode Prodi *</label>
                <input type="text" name="kode" class="form-control" maxlength="10" value="<?= esc(old('kode', $row['kode'] ?? '')) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jenjang *</label>
                <?php $jenjang = old('jenjang', $row['jenjang'] ?? 'S1'); ?>
                <select name="jenjang" class="form-select" required>
                    <?php foreach (['S1', 'D3', 'S2'] as $j): ?>
                        <option value="<?= $j ?>" <?= $jenjang === $j ? 'selected' : '' ?>><?= $j ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label">Nama Program Studi *</label>
                <input type="text" name="nama" class="form-control" maxlength="100" value="<?= esc(old('nama', $row['nama'] ?? '')) ?>" required>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-brand px-4"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data' ?></button>
                <a href="<?= base_url('prodi') ?>" class="btn btn-light border">Batal</a>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

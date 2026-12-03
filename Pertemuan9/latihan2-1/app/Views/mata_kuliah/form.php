<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $isEdit = $row !== null; ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1"><?= $isEdit ? 'Edit' : 'Tambah' ?> Mata Kuliah</h1>
        <p class="section-sub mb-0">Kolom bertanda * wajib diisi.</p>
    </div>
    <a href="<?= base_url('mata-kuliah') ?>" class="btn btn-outline-secondary">&larr; Kembali</a>
</div>

<div class="card-soft p-4">
    <form method="post" action="<?= $isEdit ? base_url('mata-kuliah/update/' . $row['id']) : base_url('mata-kuliah/store') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Program Studi *</label>
                <?php $prodiId = (int) old('prodi_id', $row['prodi_id'] ?? 0); ?>
                <select name="prodi_id" class="form-select" required>
                    <option value="">-- Pilih Program Studi --</option>
                    <?php foreach ($prodi as $p): ?>
                        <option value="<?= esc($p['id']) ?>" <?= $prodiId === (int) $p['id'] ? 'selected' : '' ?>><?= esc($p['nama']) ?> (<?= esc($p['jenjang']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kode *</label>
                <input type="text" name="kode" class="form-control" maxlength="15" value="<?= esc(old('kode', $row['kode'] ?? '')) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">SKS *</label>
                <input type="number" name="sks" class="form-control" min="1" max="6" value="<?= esc(old('sks', $row['sks'] ?? 3)) ?>" required>
            </div>
            <div class="col-md-9">
                <label class="form-label">Nama Mata Kuliah *</label>
                <input type="text" name="nama" class="form-control" maxlength="120" value="<?= esc(old('nama', $row['nama'] ?? '')) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Semester *</label>
                <input type="number" name="semester" class="form-control" min="1" max="8" value="<?= esc(old('semester', $row['semester'] ?? 1)) ?>" required>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-brand px-4"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data' ?></button>
                <a href="<?= base_url('mata-kuliah') ?>" class="btn btn-light border">Batal</a>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $isEdit = $row !== null; ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1"><?= $isEdit ? 'Edit' : 'Tambah' ?> Dosen</h1>
        <p class="section-sub mb-0">Kolom bertanda * wajib diisi.</p>
    </div>
    <a href="<?= base_url('dosen') ?>" class="btn btn-outline-secondary">&larr; Kembali</a>
</div>

<div class="card-soft p-4">
    <form method="post" action="<?= $isEdit ? base_url('dosen/update/' . $row['id']) : base_url('dosen/store') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">NIDN *</label>
                <input type="text" name="nidn" class="form-control" maxlength="20" value="<?= esc(old('nidn', $row['nidn'] ?? '')) ?>" required>
            </div>
            <div class="col-md-8">
                <label class="form-label">Nama Lengkap *</label>
                <input type="text" name="nama" class="form-control" maxlength="100" value="<?= esc(old('nama', $row['nama'] ?? '')) ?>" required>
            </div>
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
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" maxlength="120" value="<?= esc(old('email', $row['email'] ?? '')) ?>">
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-brand px-4"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data' ?></button>
                <a href="<?= base_url('dosen') ?>" class="btn btn-light border">Batal</a>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $isEdit = $row !== null; ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1"><?= $isEdit ? 'Edit' : 'Tambah' ?> Tahun Akademik</h1>
        <p class="section-sub mb-0">Format tahun akademik: 2025/2026.</p>
    </div>
    <a href="<?= base_url('tahun-akademik') ?>" class="btn btn-outline-secondary">&larr; Kembali</a>
</div>

<div class="card-soft p-4">
    <form method="post" action="<?= $isEdit ? base_url('tahun-akademik/update/' . $row['id']) : base_url('tahun-akademik/store') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Tahun Akademik *</label>
                <input type="text" name="tahun" class="form-control" placeholder="2025/2026" value="<?= esc(old('tahun', $row['tahun'] ?? '2025/2026')) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Semester *</label>
                <?php $semester = old('semester', $row['semester'] ?? 'Ganjil'); ?>
                <select name="semester" class="form-select" required>
                    <option value="Ganjil" <?= $semester === 'Ganjil' ? 'selected' : '' ?>>Ganjil</option>
                    <option value="Genap" <?= $semester === 'Genap' ? 'selected' : '' ?>>Genap</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status *</label>
                <?php $status = old('status', $row['status'] ?? 'tidak_aktif'); ?>
                <select name="status" class="form-select" required>
                    <option value="tidak_aktif" <?= $status === 'tidak_aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                    <option value="aktif" <?= $status === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                </select>
                <div class="form-text">Mengaktifkan tahun ini akan menonaktifkan tahun akademik lain.</div>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-brand px-4"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data' ?></button>
                <a href="<?= base_url('tahun-akademik') ?>" class="btn btn-light border">Batal</a>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

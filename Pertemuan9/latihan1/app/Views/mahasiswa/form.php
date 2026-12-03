<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $isEdit = $row !== null; ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1"><?= $isEdit ? 'Edit' : 'Tambah' ?> Mahasiswa</h1>
        <p class="section-sub mb-0">Lengkapi data di bawah. Kolom bertanda * wajib diisi.</p>
    </div>
    <a href="<?= base_url('mahasiswa') ?>" class="btn btn-outline-secondary">&larr; Kembali</a>
</div>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<?php if ($errors): ?>
    <div class="alert alert-danger">
        <ul class="mb-0 small">
            <?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card-soft p-4">
    <form method="post" enctype="multipart/form-data"
          action="<?= $isEdit ? base_url('mahasiswa/update/' . $row['id']) : base_url('mahasiswa/store') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">NIM *</label>
                <input type="text" name="nim" class="form-control" value="<?= esc(old('nim', $row['nim'] ?? '')) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Lengkap *</label>
                <input type="text" name="nama" class="form-control" value="<?= esc(old('nama', $row['nama'] ?? '')) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Jurusan *</label>
                <?php $jurusan = old('jurusan', $row['jurusan'] ?? ''); ?>
                <select name="jurusan" class="form-select" required>
                    <option value="">-- Pilih Jurusan --</option>
                    <?php foreach (['Teknik Informatika', 'Sistem Informasi', 'Teknik Komputer', 'Teknologi Informasi'] as $j): ?>
                        <option value="<?= esc($j) ?>" <?= $jurusan === $j ? 'selected' : '' ?>><?= esc($j) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Angkatan *</label>
                <input type="number" name="angkatan" class="form-control" min="2000" max="2100" value="<?= esc(old('angkatan', $row['angkatan'] ?? date('Y'))) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= esc(old('email', $row['email'] ?? '')) ?>">
            </div>

            <div class="col-12">
                <label class="form-label">Foto</label>
                <div class="d-flex align-items-center gap-3">
                    <?php if (! empty($row['foto'])): ?>
                        <img id="foto-preview" src="<?= base_url('uploads/' . $row['foto']) ?>" class="upload-preview" alt="Foto">
                    <?php else: ?>
                        <div class="empty-photo" id="foto-placeholder">Belum ada foto</div>
                        <img id="foto-preview" class="upload-preview d-none" alt="Preview">
                    <?php endif; ?>
                    <div class="flex-grow-1">
                        <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                        <div class="form-text">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                    </div>
                </div>
            </div>

            <div class="col-12 d-flex gap-2">
                <button class="btn btn-brand px-4"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data' ?></button>
                <a href="<?= base_url('mahasiswa') ?>" class="btn btn-light border">Batal</a>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('foto')?.addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (!file) return;
    const img = document.getElementById('foto-preview');
    const ph = document.getElementById('foto-placeholder');
    img.src = URL.createObjectURL(file);
    img.classList.remove('d-none');
    if (ph) ph.classList.add('d-none');
});
</script>
<?= $this->endSection() ?>

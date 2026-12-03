<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $isEdit = $row !== null; ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1"><?= $isEdit ? 'Edit' : 'Tambah' ?> Pengguna</h1>
        <p class="section-sub mb-0">Kolom bertanda * wajib diisi.</p>
    </div>
    <a href="<?= base_url('users') ?>" class="btn btn-outline-secondary">&larr; Kembali</a>
</div>

<div class="card-soft p-4">
    <form method="post" action="<?= $isEdit ? base_url('users/update/' . $row['id']) : base_url('users/store') ?>" autocomplete="off">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama *</label>
                <input type="text" name="name" class="form-control" maxlength="100" value="<?= esc(old('name', $row['name'] ?? '')) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" maxlength="120" value="<?= esc(old('email', $row['email'] ?? '')) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Role *</label>
                <?php $role = old('role', $row['role'] ?? 'mahasiswa'); ?>
                <select name="role" id="role" class="form-select" required>
                    <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Administrator</option>
                    <option value="dosen" <?= $role === 'dosen' ? 'selected' : '' ?>>Dosen</option>
                    <option value="mahasiswa" <?= $role === 'mahasiswa' ? 'selected' : '' ?>>Mahasiswa</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Password <?= $isEdit ? '' : '*' ?></label>
                <input type="password" name="password" class="form-control" minlength="6" <?= $isEdit ? '' : 'required' ?>>
                <div class="form-text"><?= $isEdit ? 'Kosongkan jika tidak ingin mengubah password.' : 'Minimal 6 karakter.' ?></div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Data Terkait (ref_id)</label>
                <?php $refId = (string) old('ref_id', $row['ref_id'] ?? ''); ?>
                <select name="ref_id" class="form-select">
                    <option value="">-- Tidak ada --</option>
                    <optgroup label="Dosen">
                        <?php foreach ($dosenList as $d): ?>
                            <option value="<?= esc($d['id']) ?>" <?= $refId === (string) $d['id'] ? 'selected' : '' ?>><?= esc($d['nama']) ?> (<?= esc($d['nidn']) ?>)</option>
                        <?php endforeach; ?>
                    </optgroup>
                    <optgroup label="Mahasiswa">
                        <?php foreach ($mahasiswaList as $m): ?>
                            <option value="<?= esc($m['id']) ?>" <?= $refId === (string) $m['id'] ? 'selected' : '' ?>><?= esc($m['nama']) ?> (<?= esc($m['nim']) ?>)</option>
                        <?php endforeach; ?>
                    </optgroup>
                </select>
                <div class="form-text">Hubungkan akun dengan data dosen atau mahasiswa.</div>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-brand px-4"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data' ?></button>
                <a href="<?= base_url('users') ?>" class="btn btn-light border">Batal</a>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

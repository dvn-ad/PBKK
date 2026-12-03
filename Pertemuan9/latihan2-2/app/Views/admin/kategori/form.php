<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h4 mb-1"><?= esc($title) ?></h1>
        <p class="section-sub mb-0">Slug akan dibuat otomatis dari nama kategori.</p>
    </div>
    <a href="<?= base_url('admin/kategori') ?>" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
</div>

<div class="card-soft p-4" style="max-width:640px">
    <form method="post" action="<?= esc($aksi) ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="nama">Nama Kategori</label>
            <input type="text" id="nama" name="nama" class="form-control" required
                   value="<?= esc(old('nama', $kategori['nama'] ?? '')) ?>">
        </div>
        <?php if ($kategori !== null): ?>
            <div class="mb-3">
                <label class="form-label">Slug Saat Ini</label>
                <input type="text" class="form-control" value="<?= esc($kategori['slug']) ?>" disabled>
            </div>
        <?php endif; ?>
        <div class="d-flex gap-2">
            <button class="btn btn-brand px-4"><?= $kategori !== null ? 'Simpan Perubahan' : 'Simpan Kategori' ?></button>
            <a href="<?= base_url('admin/kategori') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

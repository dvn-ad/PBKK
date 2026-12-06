<?= $this->extend('layouts/admin_main') ?>
<?= $this->section('content') ?>

<form action="/admin/categories" method="POST">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="name" class="form-control" required value="<?= old('name') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" required value="<?= old('slug') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3"><?= old('description') ?></textarea>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="/admin/categories" class="btn btn-outline-secondary">Batal</a>
</form>

<?= $this->endSection() ?>

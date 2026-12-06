<?= $this->extend('layouts/admin_main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="/admin/categories/create" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Kategori</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Slug</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td><?= $c['id'] ?></td>
                    <td><?= esc($c['name']) ?></td>
                    <td><?= esc($c['slug']) ?></td>
                    <td><span class="badge bg-<?= $c['is_active'] ? 'success' : 'danger' ?>">
                        <?= $c['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                    </span></td>
                    <td>
                        <a href="/admin/categories/edit/<?= $c['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <form action="/admin/categories/delete/<?= $c['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>

<?= $this->extend('layouts/admin_main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="/admin/products/create" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Produk</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= esc($p['name']) ?></td>
                    <td><?= esc($p['category_name'] ?? '-') ?></td>
                    <td>Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                    <td><?= $p['stock'] ?></td>
                    <td><span class="badge bg-<?= $p['status'] === 'active' ? 'success' : 'danger' ?>">
                        <?= ucfirst($p['status']) ?>
                    </span></td>
                    <td>
                        <a href="/admin/products/edit/<?= $p['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <form action="/admin/products/delete/<?= $p['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>

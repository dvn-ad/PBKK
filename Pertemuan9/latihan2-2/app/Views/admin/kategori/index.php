<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h4 mb-1">Kelola Kategori</h1>
        <p class="section-sub mb-0">Kelompokkan produk agar mudah ditemukan pembeli.</p>
    </div>
    <a href="<?= base_url('admin/kategori/create') ?>" class="btn btn-brand btn-sm">+ Tambah Kategori</a>
</div>

<div class="card-soft overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:70px">ID</th>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th class="text-center">Jumlah Produk</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($kategoriList as $row): ?>
                <tr>
                    <td class="text-muted small">#<?= esc($row['id']) ?></td>
                    <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                    <td><code><?= esc($row['slug']) ?></code></td>
                    <td class="text-center">
                        <span class="badge badge-soft"><?= esc($row['jumlah_produk']) ?> produk</span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="<?= base_url('admin/kategori/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form method="post" action="<?= base_url('admin/kategori/delete/' . $row['id']) ?>" class="d-inline"
                              onsubmit="return confirm('Hapus kategori <?= esc($row['nama'], 'js') ?>?');">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger" <?= (int) $row['jumlah_produk'] > 0 ? 'disabled title="Masih memiliki produk"' : '' ?>>
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($kategoriList === []): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

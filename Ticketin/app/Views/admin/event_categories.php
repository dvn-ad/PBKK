<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Kategori Acara</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus-lg"></i> Tambah</button>
</div>
<?php if (empty($categories)): ?>
    <div class="text-center text-muted py-4">Belum ada kategori acara.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Nama</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($categories as $c): ?>
                <tr>
                    <td><strong><?= esc($c['category_name']) ?></strong></td>
                    <td><?= esc($c['description'] ?? '-') ?></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" onclick="editCat(<?= $c['id'] ?>, <?= json_encode($c['category_name']) ?>, <?= json_encode($c['description'] ?? '') ?>)">Edit</button>
                        <form action="/admin/event-categories/<?= $c['id'] ?>/delete" method="post" style="display:inline; margin-left:4px;" onsubmit="return confirm('Yakin ingin menghapus?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="/admin/event-categories" method="post">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Tambah Kategori Acara</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <div class="mb-3"><label class="form-label">Nama Kategori</label><input type="text" name="category_name" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                </div>
                <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan</button></div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="" method="post" id="editCatForm">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Edit Kategori Acara</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" id="editCatId">
                    <div class="mb-3"><label class="form-label">Nama Kategori</label><input type="text" name="category_name" id="editCatName" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" id="editCatDesc" class="form-control" rows="2"></textarea></div>
                </div>
                <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan</button></div>
            </div>
        </form>
    </div>
</div>

<script>
function editCat(id, name, desc) {
    document.getElementById('editCatId').value = id;
    document.getElementById('editCatName').value = name;
    document.getElementById('editCatDesc').value = desc;
    document.getElementById('editCatForm').action = '/admin/event-categories/' + id;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
<?= $this->endSection() ?>

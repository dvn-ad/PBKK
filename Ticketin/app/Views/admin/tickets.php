<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Kelola Tiket - <?= esc($event['event_name']) ?></h2>
    <a href="/admin/events/<?= $event['id'] ?>/tickets/create" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
    <a href="/admin/events" class="btn btn-outline-secondary">Kembali ke Acara</a>
</div>

<?php if (empty($tickets)): ?>
    <div class="text-center text-muted py-4">Belum ada kategori tiket untuk acara ini.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Nama</th><th>Harga</th><th>Kuota</th><th>Terjual</th><th>Tersisa</th><th>Periode Jual</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $t): 
                    $available = max(0, (int)$t['quota'] - (int)$t['reserved_qty'] - (int)$t['sold_qty']);
                ?>
                <tr>
                    <td><strong><?= esc($t['ticket_name']) ?></strong></td>
                    <td>Rp<?= number_format($t['price'], 0, ',', '.') ?></td>
                    <td><?= esc($t['quota']) ?></td>
                    <td><?= esc($t['sold_qty']) ?></td>
                    <td><span class="badge bg-<?= $available <= 0 ? 'danger' : 'success' ?>"><?= $available ?></span></td>
                    <td><?= esc($t['sale_start'] ?? '-') ?> s/d <?= esc($t['sale_end'] ?? '-') ?></td>
                    <td><span class="badge bg-<?= $t['status'] === 'active' ? 'success' : 'secondary' ?>"><?= esc($t['status']) ?></span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-secondary" onclick="openEditModal(
                            <?= $t['id'] ?>, 
                            <?= json_encode($t['ticket_name']) ?>, 
                            <?= (float)$t['price'] ?>, 
                            <?= (int)$t['quota'] ?>, 
                            <?= (int)$t['max_per_order'] ?>, 
                            <?= json_encode($t['sale_start'] ?? '') ?>, 
                            <?= json_encode($t['sale_end'] ?? '') ?>, 
                            <?= json_encode($t['status']) ?>
                        )">Edit</button>
                        <form action="/admin/tickets/<?= $t['id'] ?>/delete" method="post" style="display:inline; margin-left:4px;" onsubmit="return confirm('Yakin ingin menghapus?')">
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

<!-- Add form -->
<div class="card mt-4">
    <div class="card-body">
        <h5 class="card-title">Tambah Kategori Tiket Baru</h5>
        <form action="/admin/events/<?= $event['id'] ?>/tickets" method="post">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="ticket_name" class="form-control" required placeholder="Early Bird">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="price" class="form-control" required placeholder="150000">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kuota</label>
                    <input type="number" name="quota" class="form-control" required placeholder="100">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Maks/Order</label>
                    <input type="number" name="max_per_order" class="form-control" value="10" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai Jual</label>
                    <input type="datetime-local" name="sale_start" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Akhir Jual</label>
                    <input type="datetime-local" name="sale_end" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active">Aktif</option>
                        <option value="inactive">Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="" method="post" id="editForm">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Edit Kategori Tiket</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" id="editId">
                    <div class="mb-3"><label class="form-label">Nama Kategori</label><input type="text" name="ticket_name" id="editName" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Harga</label><input type="number" name="price" id="editPrice" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Kuota</label><input type="number" name="quota" id="editQuota" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Maks/Order</label><input type="number" name="max_per_order" id="editMax" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Status</label><select name="status" id="editStatus" class="form-select"><option value="active">Aktif</option><option value="inactive">Tidak Aktif</option></select></div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(id, name, price, quota, maxPerOrder, saleStart, saleEnd, status) {
    document.getElementById('editId').value = id;
    document.getElementById('editName').value = name;
    document.getElementById('editPrice').value = price;
    document.getElementById('editQuota').value = quota;
    document.getElementById('editMax').value = maxPerOrder;
    document.getElementById('editStatus').value = status;
    const form = document.getElementById('editForm');
    form.action = '/admin/tickets/' + id;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
<?= $this->endSection() ?>

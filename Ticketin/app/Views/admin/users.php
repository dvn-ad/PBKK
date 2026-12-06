<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Pengguna</h2>
    <a href="/admin/users/create" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
</div>
<?php if (empty($users)): ?>
    <div class="text-center text-muted py-4">Belum ada pengguna.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Telepon</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><strong><?= esc($u['name']) ?></strong></td>
                    <td><?= esc($u['email']) ?></td>
                    <td><span class="badge bg-primary"><?= esc($u['role_name'] ?? '-') ?></span></td>
                    <td>
                        <span class="badge bg-<?= $u['status'] === 'active' ? 'success' : 'danger' ?>">
                            <?= esc($u['status']) ?>
                        </span>
                    </td>
                    <td><?= esc($u['phone'] ?? '-') ?></td>
                    <td>
                        <a href="/admin/users/<?= $u['id'] ?>/edit" class="btn btn-sm btn-outline-primary">Edit</a>
                        <button class="btn btn-sm btn-outline-<?= $u['status'] === 'active' ? 'warning' : 'success' ?>" onclick="toggleUser(<?= $u['id'] ?>, '<?= $u['status'] === 'active' ? 'inactive' : 'active' ?>')">
                            <?= $u['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>
                        </button>
                        <?php if ($u['id'] != session()->get('user_id')): ?>
                        <form action="/admin/users/<?= $u['id'] ?>/delete" method="post" style="display:inline; margin-left:4px;" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

<script>
function toggleUser(id, newStatus) {
    if (!confirm('Ubah status pengguna menjadi ' + newStatus + '?')) return;
    fetch('/admin/users/' + id + '/toggle', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            [document.querySelector('meta[name="csrf-header"]').content]: document.querySelector('meta[name="csrf-token"]').content
        }
    }).then(r => r.json()).then(data => {
        if (data.status === 'ok') location.reload();
    });
}
</script>

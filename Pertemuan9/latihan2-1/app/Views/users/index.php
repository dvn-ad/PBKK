<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Data Pengguna</h1>
        <p class="section-sub mb-0">Akun login untuk administrator, dosen, dan mahasiswa.</p>
    </div>
    <a href="<?= base_url('users/create') ?>" class="btn btn-brand">+ Tambah Pengguna</a>
</div>

<div class="card-soft p-4">
    <form class="row g-2 mb-3" method="get" action="<?= base_url('users') ?>">
        <div class="col-md-5">
            <input type="text" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari nama, email, atau role...">
        </div>
        <div class="col-auto"><button class="btn btn-outline-primary">Cari</button></div>
        <?php if ($q !== ''): ?>
            <div class="col-auto"><a href="<?= base_url('users') ?>" class="btn btn-outline-secondary">Reset</a></div>
        <?php endif; ?>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th style="width:120px;">Role</th>
                    <th>Data Terkait</th>
                    <th class="text-end" style="width:170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $row): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar" style="width:32px;height:32px;font-size:.75rem;"><?= esc(strtoupper(substr($row['name'], 0, 1))) ?></span>
                            <span class="fw-semibold"><?= esc($row['name']) ?></span>
                        </div>
                    </td>
                    <td class="small text-muted"><?= esc($row['email']) ?></td>
                    <td>
                        <?php
                        $badge = match ($row['role']) {
                            'admin'     => 'text-bg-danger',
                            'dosen'     => 'text-bg-primary',
                            default     => 'text-bg-success',
                        };
                        ?>
                        <span class="badge <?= $badge ?>"><?= esc(label_role($row['role'])) ?></span>
                    </td>
                    <td class="small text-muted"><?= esc($row['ref_nama']) ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= base_url('users/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <?php if ((int) $row['id'] !== (int) session('user')['id']): ?>
                            <form method="post" action="<?= base_url('users/delete/' . $row['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus akun pengguna ini?')">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $users): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Data pengguna tidak ditemukan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3"><?= $pager->links() ?></div>
</div>
<?= $this->endSection() ?>

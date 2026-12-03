<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Data Mahasiswa</h1>
        <p class="section-sub mb-0">CRUD lengkap dengan pencarian, pagination, dan foto.</p>
    </div>
    <a href="<?= base_url('mahasiswa/create') ?>" class="btn btn-brand">+ Tambah Mahasiswa</a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card-soft p-4">
    <form class="row g-2 mb-3" method="get" action="<?= base_url('mahasiswa') ?>">
        <div class="col-md-5">
            <input type="text" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari nama, NIM, atau jurusan...">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-primary">Cari</button>
        </div>
        <?php if ($q !== ''): ?>
            <div class="col-auto"><a href="<?= base_url('mahasiswa') ?>" class="btn btn-outline-secondary">Reset</a></div>
        <?php endif; ?>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th style="width:56px">Foto</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Angkatan</th>
                    <th>Email</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($mahasiswa as $row): ?>
                <tr>
                    <td>
                        <?php if (! empty($row['foto'])): ?>
                            <img src="<?= base_url('uploads/' . $row['foto']) ?>" class="table-avatar" alt="Foto <?= esc($row['nama']) ?>">
                        <?php else: ?>
                            <span class="table-avatar d-inline-grid" style="display:inline-grid;place-items:center;font-weight:700;color:#4f46e5;">
                                <?= esc(strtoupper(substr($row['nama'], 0, 1))) ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="small"><?= esc($row['nim']) ?></td>
                    <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                    <td><span class="badge badge-soft"><?= esc($row['jurusan']) ?></span></td>
                    <td class="small text-muted"><?= esc($row['angkatan']) ?></td>
                    <td class="small text-muted"><?= esc($row['email'] ?: '-') ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= base_url('mahasiswa/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="post" action="<?= base_url('mahasiswa/delete/' . $row['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus data <?= esc($row['nama'], 'js') ?>?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $mahasiswa): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3"><?= $this->include('partials/pager') ?></div>
</div>
<?= $this->endSection() ?>

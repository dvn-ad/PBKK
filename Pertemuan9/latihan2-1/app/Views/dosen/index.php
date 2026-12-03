<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Data Dosen</h1>
        <p class="section-sub mb-0">Kelola data dosen dan program studinya.</p>
    </div>
    <a href="<?= base_url('dosen/create') ?>" class="btn btn-brand">+ Tambah Dosen</a>
</div>

<div class="card-soft p-4">
    <form class="row g-2 mb-3" method="get" action="<?= base_url('dosen') ?>">
        <div class="col-md-5">
            <input type="text" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari NIDN, nama, email, atau prodi...">
        </div>
        <div class="col-auto"><button class="btn btn-outline-primary">Cari</button></div>
        <?php if ($q !== ''): ?>
            <div class="col-auto"><a href="<?= base_url('dosen') ?>" class="btn btn-outline-secondary">Reset</a></div>
        <?php endif; ?>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th style="width:130px;">NIDN</th>
                    <th>Nama Dosen</th>
                    <th>Program Studi</th>
                    <th>Email</th>
                    <th class="text-end" style="width:170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($dosen as $row): ?>
                <tr>
                    <td class="small"><?= esc($row['nidn']) ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar" style="width:32px;height:32px;font-size:.75rem;"><?= esc(strtoupper(substr($row['nama'], 0, 1))) ?></span>
                            <span class="fw-semibold"><?= esc($row['nama']) ?></span>
                        </div>
                    </td>
                    <td class="small text-muted"><?= esc($row['nama_prodi']) ?> (<?= esc($row['jenjang']) ?>)</td>
                    <td class="small text-muted"><?= esc($row['email'] ?: '-') ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= base_url('dosen/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="post" action="<?= base_url('dosen/delete/' . $row['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus data dosen ini?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $dosen): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Data dosen tidak ditemukan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3"><?= $pager->links() ?></div>
</div>
<?= $this->endSection() ?>

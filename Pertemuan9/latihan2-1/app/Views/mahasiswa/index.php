<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Data Mahasiswa</h1>
        <p class="section-sub mb-0">Kelola data induk mahasiswa seluruh program studi.</p>
    </div>
    <a href="<?= base_url('mahasiswa/create') ?>" class="btn btn-brand">+ Tambah Mahasiswa</a>
</div>

<div class="card-soft p-4">
    <form class="row g-2 mb-3" method="get" action="<?= base_url('mahasiswa') ?>">
        <div class="col-md-5">
            <input type="text" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari NIM, nama, atau program studi...">
        </div>
        <div class="col-auto"><button class="btn btn-outline-primary">Cari</button></div>
        <?php if ($q !== ''): ?>
            <div class="col-auto"><a href="<?= base_url('mahasiswa') ?>" class="btn btn-outline-secondary">Reset</a></div>
        <?php endif; ?>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th style="width:120px;">NIM</th>
                    <th>Nama</th>
                    <th>Program Studi</th>
                    <th style="width:90px;">Angkatan</th>
                    <th style="width:70px;">JK</th>
                    <th>Email</th>
                    <th class="text-end" style="width:170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($mahasiswa as $row): ?>
                <tr>
                    <td class="small"><?= esc($row['nim']) ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar" style="width:32px;height:32px;font-size:.75rem;"><?= esc(strtoupper(substr($row['nama'], 0, 1))) ?></span>
                            <span class="fw-semibold"><?= esc($row['nama']) ?></span>
                        </div>
                    </td>
                    <td class="small text-muted"><?= esc($row['nama_prodi']) ?> (<?= esc($row['jenjang']) ?>)</td>
                    <td class="small text-muted"><?= esc($row['angkatan']) ?></td>
                    <td><span class="badge text-bg-light border"><?= esc($row['jenis_kelamin']) ?></span></td>
                    <td class="small text-muted"><?= esc($row['email'] ?: '-') ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= base_url('mahasiswa/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="post" action="<?= base_url('mahasiswa/delete/' . $row['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus data mahasiswa ini? Seluruh KRS dan nilai terkait juga akan terhapus.')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $mahasiswa): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Data mahasiswa tidak ditemukan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3"><?= $pager->links() ?></div>
</div>
<?= $this->endSection() ?>

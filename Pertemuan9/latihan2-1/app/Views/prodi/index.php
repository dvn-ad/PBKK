<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Data Program Studi</h1>
        <p class="section-sub mb-0">Kelola program studi beserta jurusan dan jenjangnya.</p>
    </div>
    <a href="<?= base_url('prodi/create') ?>" class="btn btn-brand">+ Tambah Prodi</a>
</div>

<div class="card-soft p-4">
    <form class="row g-2 mb-3" method="get" action="<?= base_url('prodi') ?>">
        <div class="col-md-5">
            <input type="text" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari kode, nama prodi, atau jurusan...">
        </div>
        <div class="col-auto"><button class="btn btn-outline-primary">Cari</button></div>
        <?php if ($q !== ''): ?>
            <div class="col-auto"><a href="<?= base_url('prodi') ?>" class="btn btn-outline-secondary">Reset</a></div>
        <?php endif; ?>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th style="width:110px;">Kode</th>
                    <th>Nama Program Studi</th>
                    <th>Jurusan</th>
                    <th style="width:80px;">Jenjang</th>
                    <th style="width:110px;">Mahasiswa</th>
                    <th class="text-end" style="width:170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($prodi as $row): ?>
                <tr>
                    <td><span class="badge badge-soft"><?= esc($row['kode']) ?></span></td>
                    <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                    <td class="small text-muted"><?= esc($row['nama_jurusan']) ?></td>
                    <td><span class="badge text-bg-light border"><?= esc($row['jenjang']) ?></span></td>
                    <td class="small text-muted"><?= esc($row['jumlah_mahasiswa']) ?> mhs</td>
                    <td class="text-end text-nowrap">
                        <a href="<?= base_url('prodi/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="post" action="<?= base_url('prodi/delete/' . $row['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus data program studi ini?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $prodi): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Data program studi tidak ditemukan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3"><?= $pager->links() ?></div>
</div>
<?= $this->endSection() ?>

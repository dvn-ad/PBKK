<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Data Jurusan</h1>
        <p class="section-sub mb-0">Kelola data jurusan yang menaungi program studi.</p>
    </div>
    <a href="<?= base_url('jurusan/create') ?>" class="btn btn-brand">+ Tambah Jurusan</a>
</div>

<div class="card-soft p-4">
    <form class="row g-2 mb-3" method="get" action="<?= base_url('jurusan') ?>">
        <div class="col-md-5">
            <input type="text" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari kode atau nama jurusan...">
        </div>
        <div class="col-auto"><button class="btn btn-outline-primary">Cari</button></div>
        <?php if ($q !== ''): ?>
            <div class="col-auto"><a href="<?= base_url('jurusan') ?>" class="btn btn-outline-secondary">Reset</a></div>
        <?php endif; ?>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th style="width:130px;">Kode</th>
                    <th>Nama Jurusan</th>
                    <th style="width:150px;">Program Studi</th>
                    <th class="text-end" style="width:170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($jurusan as $row): ?>
                <tr>
                    <td><span class="badge badge-soft"><?= esc($row['kode']) ?></span></td>
                    <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                    <td class="small text-muted"><?= esc($row['jumlah_prodi']) ?> prodi</td>
                    <td class="text-end text-nowrap">
                        <a href="<?= base_url('jurusan/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="post" action="<?= base_url('jurusan/delete/' . $row['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus data jurusan ini?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $jurusan): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">Data jurusan tidak ditemukan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3"><?= $pager->links() ?></div>
</div>
<?= $this->endSection() ?>

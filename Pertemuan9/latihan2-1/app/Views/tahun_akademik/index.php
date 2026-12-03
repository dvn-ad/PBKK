<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Data Tahun Akademik</h1>
        <p class="section-sub mb-0">Hanya satu tahun akademik yang dapat berstatus aktif.</p>
    </div>
    <a href="<?= base_url('tahun-akademik/create') ?>" class="btn btn-brand">+ Tambah Tahun Akademik</a>
</div>

<div class="card-soft p-4">
    <form class="row g-2 mb-3" method="get" action="<?= base_url('tahun-akademik') ?>">
        <div class="col-md-5">
            <input type="text" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari tahun, semester, atau status...">
        </div>
        <div class="col-auto"><button class="btn btn-outline-primary">Cari</button></div>
        <?php if ($q !== ''): ?>
            <div class="col-auto"><a href="<?= base_url('tahun-akademik') ?>" class="btn btn-outline-secondary">Reset</a></div>
        <?php endif; ?>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th style="width:140px;">Tahun</th>
                    <th style="width:110px;">Semester</th>
                    <th style="width:130px;">Status</th>
                    <th class="text-end" style="width:310px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($tahunAkademik as $row): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($row['tahun']) ?></td>
                    <td><?= esc($row['semester']) ?></td>
                    <td>
                        <?php if ($row['status'] === 'aktif'): ?>
                            <span class="badge text-bg-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge text-bg-secondary">Tidak Aktif</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <?php if ($row['status'] !== 'aktif'): ?>
                            <form method="post" action="<?= base_url('tahun-akademik/aktifkan/' . $row['id']) ?>" class="d-inline">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-success">Aktifkan</button>
                            </form>
                        <?php endif; ?>
                        <a href="<?= base_url('tahun-akademik/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="post" action="<?= base_url('tahun-akademik/delete/' . $row['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus data tahun akademik ini?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $tahunAkademik): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">Data tahun akademik tidak ditemukan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3"><?= $pager->links() ?></div>
</div>
<?= $this->endSection() ?>

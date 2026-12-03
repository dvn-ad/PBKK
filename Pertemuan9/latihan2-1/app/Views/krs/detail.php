<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Detail KRS</h1>
        <p class="section-sub mb-0"><?= esc($header['tahun']) ?> &mdash; <?= esc($header['semester']) ?></p>
    </div>
    <a href="<?= base_url('krs') ?>" class="btn btn-outline-secondary">&larr; Kembali</a>
</div>

<div class="card-soft p-4 mb-4">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="mini-stat">
                <div class="label">Mahasiswa</div>
                <div class="value" style="font-size:.95rem;"><?= esc($header['nama_mahasiswa']) ?></div>
                <div class="small text-muted"><?= esc($header['nim']) ?> &middot; <?= esc($header['nama_prodi']) ?> &middot; <?= esc($header['angkatan']) ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mini-stat">
                <div class="label">Tahun Akademik</div>
                <div class="value" style="font-size:.95rem;"><?= esc($header['tahun']) ?></div>
                <div class="small text-muted"><?= esc($header['semester']) ?></div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="mini-stat">
                <div class="label">Total SKS</div>
                <div class="value"><?= esc($rekap['sks']) ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mini-stat">
                <div class="label">IPS Semester</div>
                <div class="value"><?= number_format($rekap['ips'], 2) ?></div>
                <div class="small text-muted">Dari <?= esc($rekap['sks_bernilai']) ?> SKS bernilai</div>
            </div>
        </div>
    </div>
</div>

<div class="card-soft p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-bold mb-0">Mata Kuliah Diambil</h2>
        <div>
            <?php
            $badge = match ($header['status']) {
                'disetujui' => 'text-bg-success',
                'ditolak'   => 'text-bg-danger',
                default     => 'text-bg-secondary',
            };
            ?>
            <span class="badge <?= $badge ?>"><?= esc(ucfirst($header['status'])) ?></span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th style="width:110px;">Kode</th>
                    <th>Mata Kuliah</th>
                    <th style="width:70px;">SKS</th>
                    <th style="width:80px;">Semester</th>
                    <th style="width:100px;">Nilai</th>
                    <th style="width:90px;">Bobot</th>
                    <th style="width:80px;">Mutu</th>
                    <?php if ($isMhs): ?>
                        <th class="text-end" style="width:90px;">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($detail as $row): ?>
                <tr>
                    <td><span class="badge badge-soft"><?= esc($row['kode']) ?></span></td>
                    <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                    <td><?= esc($row['sks']) ?></td>
                    <td class="small text-muted"><?= esc($row['semester']) ?></td>
                    <td>
                        <?php if ($row['nilai_huruf']): ?>
                            <span class="grade grade-<?= esc(strtolower($row['nilai_huruf'])) ?>"><?= esc($row['nilai_huruf']) ?></span>
                            <span class="small text-muted ms-1"><?= esc(number_format((float) $row['nilai_angka'], 2)) ?></span>
                        <?php else: ?>
                            <span class="text-muted small">Belum dinilai</span>
                        <?php endif; ?>
                    </td>
                    <td class="small"><?= $row['bobot'] !== null ? esc(number_format((float) $row['bobot'], 2)) : '-' ?></td>
                    <td class="small"><?= $row['bobot'] !== null ? esc(number_format((float) $row['bobot'] * (int) $row['sks'], 2)) : '-' ?></td>
                    <?php if ($isMhs): ?>
                        <td class="text-end">
                            <?php if ($row['nilai_angka'] === null): ?>
                                <form method="post" action="<?= base_url('krs/detail/delete/' . $row['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus mata kuliah ini dari KRS?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted small">&mdash;</span>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            <?php if (! $detail): ?>
                <tr><td colspan="<?= $isMhs ? 8 : 7 ?>" class="text-center text-muted py-4">Belum ada mata kuliah pada KRS ini.</td></tr>
            <?php endif; ?>
            </tbody>
            <?php if ($detail): ?>
                <tfoot>
                    <tr class="fw-semibold">
                        <td colspan="2" class="text-end">Total</td>
                        <td><?= esc($rekap['sks']) ?></td>
                        <td colspan="2"></td>
                        <td colspan="2"><?= number_format($rekap['mutu'], 2) ?></td>
                        <?php if ($isMhs): ?><td></td><?php endif; ?>
                    </tr>
                </tfoot>
            <?php endif; ?>
        </table>
    </div>

    <?php if ($isMhs): ?>
        <a href="<?= base_url('krs/create') ?>" class="btn btn-brand mt-3">+ Tambah Mata Kuliah</a>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

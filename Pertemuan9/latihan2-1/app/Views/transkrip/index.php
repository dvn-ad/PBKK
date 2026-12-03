<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Transkrip Nilai</h1>
        <p class="section-sub mb-0">Seluruh mata kuliah yang telah ditempuh, dikelompokkan per semester.</p>
    </div>
    <button type="button" class="btn btn-outline-secondary no-print" onclick="window.print()">Cetak Transkrip</button>
</div>

<?php if (! $isMhs): ?>
    <div class="card-soft p-4 mb-4 no-print">
        <form class="row g-2 align-items-end" method="get" action="<?= base_url('transkrip') ?>">
            <div class="col-md-9">
                <label class="form-label">Mahasiswa</label>
                <select name="mahasiswa_id" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($mhsList as $item): ?>
                        <option value="<?= esc($item['id']) ?>" <?= $mhs && (int) $mhs['id'] === (int) $item['id'] ? 'selected' : '' ?>>
                            <?= esc($item['nim']) ?> &mdash; <?= esc($item['nama']) ?> (<?= esc($item['nama_prodi']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-grid">
                <button class="btn btn-outline-primary">Tampilkan</button>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php if (! $mhs): ?>
    <div class="alert alert-warning">Data mahasiswa belum tersedia.</div>
<?php else: ?>
    <div class="card-soft p-4 mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6">
                <div class="fw-bold"><?= esc($mhs['nama']) ?></div>
                <div class="small text-muted"><?= esc($mhs['nim']) ?> &middot; <?= esc($mhs['nama_prodi']) ?> &middot; Angkatan <?= esc($mhs['angkatan']) ?></div>
                <div class="small text-muted">Institut Teknologi Sepuluh Nopember</div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="mini-stat">
                    <div class="label">Total SKS Lulus</div>
                    <div class="value"><?= esc($totalSks) ?></div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="mini-stat">
                    <div class="label">IPK</div>
                    <div class="value"><?= number_format($ipk, 2) ?></div>
                </div>
            </div>
        </div>
    </div>

    <?php if (! $semester): ?>
        <div class="alert alert-info">Belum ada nilai yang tercatat.</div>
    <?php endif; ?>

    <?php foreach ($semester as $group): ?>
        <div class="card-soft p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Semester <?= esc($group['semester']) ?> &mdash; <?= esc($group['tahun']) ?></h2>
                <div class="d-flex gap-2">
                    <span class="badge text-bg-light border"><?= esc($group['rekap']['sks']) ?> SKS</span>
                    <span class="badge text-bg-light border">IPS <?= number_format($group['rekap']['ips'], 2) ?></span>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width:110px;">Kode</th>
                            <th>Mata Kuliah</th>
                            <th style="width:70px;">SKS</th>
                            <th style="width:100px;">Angka</th>
                            <th style="width:80px;">Huruf</th>
                            <th style="width:80px;">Bobot</th>
                            <th style="width:90px;">Mutu</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($group['rows'] as $row): ?>
                        <tr>
                            <td><span class="badge badge-soft"><?= esc($row['kode']) ?></span></td>
                            <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                            <td><?= esc($row['sks']) ?></td>
                            <td class="small"><?= $row['nilai_angka'] !== null ? esc(number_format((float) $row['nilai_angka'], 2)) : '-' ?></td>
                            <td>
                                <?php if ($row['nilai_huruf']): ?>
                                    <span class="grade grade-<?= esc(strtolower($row['nilai_huruf'])) ?>"><?= esc($row['nilai_huruf']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="small"><?= $row['bobot'] !== null ? esc(number_format((float) $row['bobot'], 2)) : '-' ?></td>
                            <td class="small"><?= $row['bobot'] !== null ? esc(number_format((float) $row['bobot'] * (int) $row['sks'], 2)) : '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="fw-semibold">
                            <td colspan="2" class="text-end">Jumlah</td>
                            <td><?= esc($group['rekap']['sks']) ?></td>
                            <td colspan="2"></td>
                            <td colspan="2"><?= number_format($group['rekap']['mutu'], 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<?= $this->endSection() ?>

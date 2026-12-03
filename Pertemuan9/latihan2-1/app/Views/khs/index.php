<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Kartu Hasil Studi</h1>
        <p class="section-sub mb-0">Rekap nilai mahasiswa per tahun akademik.</p>
    </div>
    <button type="button" class="btn btn-outline-secondary no-print" onclick="window.print()">Cetak</button>
</div>

<?php if (! $isMhs): ?>
    <div class="card-soft p-4 mb-4 no-print">
        <form class="row g-2 align-items-end" method="get" action="<?= base_url('khs') ?>">
            <div class="col-md-5">
                <label class="form-label">Mahasiswa</label>
                <select name="mahasiswa_id" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($mhsList as $item): ?>
                        <option value="<?= esc($item['id']) ?>" <?= $mhs && (int) $mhs['id'] === (int) $item['id'] ? 'selected' : '' ?>>
                            <?= esc($item['nim']) ?> &mdash; <?= esc($item['nama']) ?> (<?= esc($item['nama_prodi']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">Tahun Akademik</label>
                <select name="tahun_akademik_id" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($taList as $item): ?>
                        <option value="<?= esc($item['id']) ?>" <?= $ta && (int) $ta['id'] === (int) $item['id'] ? 'selected' : '' ?>>
                            <?= esc($item['tahun']) ?> &mdash; <?= esc($item['semester']) ?><?= $item['status'] === 'aktif' ? ' (aktif)' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-outline-primary">Tampilkan</button>
            </div>
        </form>
    </div>
<?php elseif ($ta): ?>
    <div class="card-soft p-4 mb-4 no-print">
        <form class="row g-2 align-items-end" method="get" action="<?= base_url('khs') ?>">
            <div class="col-md-8">
                <label class="form-label">Tahun Akademik</label>
                <select name="tahun_akademik_id" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($taList as $item): ?>
                        <option value="<?= esc($item['id']) ?>" <?= $ta && (int) $ta['id'] === (int) $item['id'] ? 'selected' : '' ?>>
                            <?= esc($item['tahun']) ?> &mdash; <?= esc($item['semester']) ?><?= $item['status'] === 'aktif' ? ' (aktif)' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-grid">
                <button class="btn btn-outline-primary">Tampilkan</button>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php if (! $mhs || ! $ta): ?>
    <div class="alert alert-warning">Data mahasiswa atau tahun akademik belum tersedia.</div>
<?php else: ?>
    <div class="card-soft p-4 mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-lg-5">
                <div class="fw-bold"><?= esc($mhs['nama']) ?></div>
                <div class="small text-muted"><?= esc($mhs['nim']) ?> &middot; <?= esc($mhs['nama_prodi']) ?> &middot; Angkatan <?= esc($mhs['angkatan']) ?></div>
                <div class="small text-muted">Tahun Akademik <?= esc($ta['tahun']) ?> &mdash; <?= esc($ta['semester']) ?></div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="mini-stat">
                    <div class="label">SKS</div>
                    <div class="value"><?= esc($rekap['sks']) ?></div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="mini-stat">
                    <div class="label">IPS</div>
                    <div class="value"><?= number_format($rekap['ips'], 2) ?></div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="mini-stat">
                    <div class="label">IPK Kumulatif</div>
                    <div class="value"><?= number_format($ipk['ips'], 2) ?></div>
                    <div class="small text-muted"><?= esc($ipk['sks_bernilai']) ?> SKS bernilai</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-soft p-4">
        <h2 class="h6 fw-bold mb-3">Nilai Semester</h2>
        <div class="table-responsive">
            <table class="table align-middle">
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
                <?php foreach ($rows as $row): ?>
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
                <?php if (! $rows): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada mata kuliah atau nilai pada semester ini.</td></tr>
                <?php endif; ?>
                </tbody>
                <?php if ($rows): ?>
                    <tfoot>
                        <tr class="fw-semibold">
                            <td colspan="2" class="text-end">Jumlah</td>
                            <td><?= esc($rekap['sks']) ?></td>
                            <td colspan="2"></td>
                            <td colspan="2"><?= number_format($rekap['mutu'], 2) ?></td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-end text-muted small">Indeks Prestasi Semester (IPS)</td>
                            <td colspan="2" class="fw-bold"><?= number_format($rekap['ips'], 2) ?></td>
                        </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

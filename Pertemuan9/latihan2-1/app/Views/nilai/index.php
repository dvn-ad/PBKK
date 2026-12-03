<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Input Nilai</h1>
        <p class="section-sub mb-0">Masukkan nilai angka 0&ndash;100. Nilai huruf dan bobot dihitung otomatis.</p>
    </div>
    <span class="badge text-bg-light border">A / AB / B / BC / C / D / E</span>
</div>

<div class="card-soft p-4 mb-4">
    <form class="row g-2 align-items-end" method="get" action="<?= base_url('nilai') ?>">
        <div class="col-md-3">
            <label class="form-label">Tahun Akademik</label>
            <select name="tahun_akademik_id" class="form-select">
                <option value="0">Semua</option>
                <?php foreach ($taList as $item): ?>
                    <option value="<?= esc($item['id']) ?>" <?= (int) $taId === (int) $item['id'] ? 'selected' : '' ?>>
                        <?= esc($item['tahun']) ?> &mdash; <?= esc($item['semester']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Mahasiswa</label>
            <select name="mahasiswa_id" class="form-select">
                <option value="0">Semua mahasiswa</option>
                <?php foreach ($mhsList as $item): ?>
                    <option value="<?= esc($item['id']) ?>" <?= (int) $mhsId === (int) $item['id'] ? 'selected' : '' ?>>
                        <?= esc($item['nim']) ?> &mdash; <?= esc($item['nama']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Pencarian</label>
            <input type="text" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="NIM, nama mahasiswa, atau mata kuliah...">
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-outline-primary">Terapkan</button>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="mini-stat">
            <div class="label">Total Baris</div>
            <div class="value"><?= esc($total) ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="mini-stat">
            <div class="label">Sudah Dinilai</div>
            <div class="value"><?= esc($sudahDinilai) ?></div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="mini-stat">
            <div class="label">Belum Dinilai</div>
            <div class="value"><?= esc($total - $sudahDinilai) ?></div>
        </div>
    </div>
</div>

<div class="card-soft p-4">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Mata Kuliah</th>
                    <th style="width:120px;">Tahun / Sem</th>
                    <th style="width:180px;">Nilai Angka</th>
                    <th style="width:80px;">Huruf</th>
                    <th style="width:80px;">Bobot</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td>
                        <div class="fw-semibold small"><?= esc($row['nama_mahasiswa']) ?></div>
                        <div class="text-muted" style="font-size:.72rem;"><?= esc($row['nim']) ?></div>
                    </td>
                    <td>
                        <div class="small fw-semibold"><?= esc($row['kode']) ?> &mdash; <?= esc($row['nama_mk']) ?></div>
                        <div class="text-muted" style="font-size:.72rem;"><?= esc($row['sks']) ?> SKS</div>
                    </td>
                    <td class="small text-muted"><?= esc($row['tahun']) ?><br><?= esc($row['semester']) ?></td>
                    <td>
                        <form method="post" action="<?= base_url('nilai/save/' . $row['id']) ?>" class="d-flex gap-1">
                            <?= csrf_field() ?>
                            <input type="number" name="nilai_angka" class="form-control form-control-sm" min="0" max="100" step="0.01"
                                   value="<?= $row['nilai_angka'] !== null ? esc(number_format((float) $row['nilai_angka'], 2, '.', '')) : '' ?>"
                                   placeholder="0-100" required style="max-width:100px;">
                            <button class="btn btn-sm btn-brand">Simpan</button>
                        </form>
                    </td>
                    <td>
                        <?php if ($row['nilai_huruf']): ?>
                            <span class="grade grade-<?= esc(strtolower($row['nilai_huruf'])) ?>"><?= esc($row['nilai_huruf']) ?></span>
                        <?php else: ?>
                            <span class="text-muted small">-</span>
                        <?php endif; ?>
                    </td>
                    <td class="small"><?= $row['bobot'] !== null ? esc(number_format((float) $row['bobot'], 2)) : '-' ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $rows): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data KRS pada filter yang dipilih.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="alert alert-light border small mb-0 mt-3">
        <strong>Pedoman konversi:</strong>
        A &ge; 85 (4.00) &middot; AB &ge; 80 (3.50) &middot; B &ge; 75 (3.00) &middot; BC &ge; 70 (2.50) &middot;
        C &ge; 65 (2.00) &middot; D &ge; 55 (1.00) &middot; E &lt; 55 (0.00).
    </div>
</div>
<?= $this->endSection() ?>

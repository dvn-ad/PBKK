<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="section-title h3 mb-1">Dashboard</h1>
        <p class="section-sub mb-0">
            Selamat datang, <strong><?= esc(session('user')['name']) ?></strong>.
            <?php if ($tahunAktif): ?>
                Tahun akademik aktif: <strong><?= esc($tahunAktif['tahun']) ?> &mdash; <?= esc($tahunAktif['semester']) ?></strong>.
            <?php else: ?>
                Belum ada tahun akademik aktif.
            <?php endif; ?>
        </p>
    </div>
    <?php if (session('user')['role'] === 'admin'): ?>
        <div class="d-flex gap-2">
            <a href="<?= base_url('mahasiswa/create') ?>" class="btn btn-brand">+ Mahasiswa</a>
            <a href="<?= base_url('tahun-akademik') ?>" class="btn btn-outline-secondary">Tahun Akademik</a>
        </div>
    <?php elseif (session('user')['role'] === 'mahasiswa'): ?>
        <a href="<?= base_url('krs/create') ?>" class="btn btn-brand">+ Isi KRS</a>
    <?php endif; ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon">&#127891;</div>
            <div class="stat-value"><?= esc($totalMahasiswa) ?></div>
            <div class="stat-label">Mahasiswa</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon">&#128104;&#8205;&#127979;</div>
            <div class="stat-value"><?= esc($totalDosen) ?></div>
            <div class="stat-label">Dosen</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon">&#127979;</div>
            <div class="stat-value"><?= esc($totalProdi) ?></div>
            <div class="stat-label">Program Studi</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon">&#128218;</div>
            <div class="stat-value"><?= esc($totalMataKuliah) ?></div>
            <div class="stat-label">Mata Kuliah</div>
        </div>
    </div>
</div>

<?php if ($personal): ?>
    <div class="card-soft p-4 mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-3">
                    <span class="avatar" style="width:52px;height:52px;font-size:1.15rem;"><?= esc(strtoupper(substr($personal['nama'], 0, 1))) ?></span>
                    <div>
                        <div class="fw-bold"><?= esc($personal['nama']) ?></div>
                        <div class="small text-muted"><?= esc($personal['nim']) ?> &middot; <?= esc($personal['nama_prodi']) ?> (<?= esc($personal['jenjang'] ?? '') ?>)</div>
                        <div class="small text-muted"><?= esc($personal['nama_jurusan']) ?> &middot; Angkatan <?= esc($personal['angkatan']) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="mini-stat">
                    <div class="label">IPK</div>
                    <div class="value"><?= number_format($ipk, 2) ?></div>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="mini-stat">
                    <div class="label">SKS Lulus</div>
                    <div class="value"><?= esc($totalSks) ?></div>
                </div>
            </div>
            <div class="col-lg-2 text-lg-end">
                <a href="<?= base_url('transkrip') ?>" class="btn btn-sm btn-outline-primary">Transkrip</a>
            </div>
        </div>
    </div>
<?php elseif ($dosenProfile): ?>
    <div class="card-soft p-4 mb-4">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <span class="avatar" style="width:52px;height:52px;font-size:1.15rem;"><?= esc(strtoupper(substr($dosenProfile['nama'], 0, 1))) ?></span>
            <div class="flex-grow-1">
                <div class="fw-bold"><?= esc($dosenProfile['nama']) ?></div>
                <div class="small text-muted">NIDN <?= esc($dosenProfile['nidn']) ?> &middot; <?= esc($dosenProfile['email'] ?: '-') ?></div>
            </div>
            <a href="<?= base_url('nilai') ?>" class="btn btn-brand">Input Nilai</a>
        </div>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-soft p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0"><?= $personal ? 'KRS Terbaru Saya' : 'KRS Terbaru' ?></h2>
                <a href="<?= base_url('krs') ?>" class="small">Lihat semua &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Mahasiswa</th>
                            <th>Tahun Akademik</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recentKrs as $row): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold small"><?= esc($row['nama_mahasiswa']) ?></div>
                                <div class="text-muted" style="font-size:.72rem;"><?= esc($row['nim']) ?> &middot; <?= esc($row['nama_prodi']) ?></div>
                            </td>
                            <td class="small"><?= esc($row['tahun']) ?> &middot; <?= esc($row['semester']) ?></td>
                            <td>
                                <?php
                                $badge = match ($row['status']) {
                                    'disetujui' => 'text-bg-success',
                                    'ditolak'   => 'text-bg-danger',
                                    default     => 'text-bg-secondary',
                                };
                                ?>
                                <span class="badge <?= $badge ?>"><?= esc(ucfirst($row['status'])) ?></span>
                            </td>
                            <td class="text-end"><a href="<?= base_url('krs/detail/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (! $recentKrs): ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data KRS.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-soft p-4 h-100">
            <h2 class="h6 fw-bold mb-3">Sebaran Mahasiswa per Prodi</h2>
            <?php
            $max = 0;
            foreach ($prodiStats as $stat) {
                $max = max($max, (int) $stat['jumlah']);
            }
            ?>
            <?php foreach ($prodiStats as $stat): ?>
                <?php $width = $max > 0 ? round(((int) $stat['jumlah'] / $max) * 100) : 0; ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold"><?= esc($stat['nama']) ?> <span class="text-muted">(<?= esc($stat['jenjang']) ?>)</span></span>
                        <span class="text-muted"><?= esc($stat['jumlah']) ?> mhs</span>
                    </div>
                    <div class="progress" style="height:7px;">
                        <div class="progress-bar" role="progressbar" style="width: <?= $width ?>%; background: linear-gradient(90deg,#4f46e5,#7c3aed);" aria-valuenow="<?= $width ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (! $prodiStats): ?>
                <p class="small text-muted mb-0">Belum ada data program studi.</p>
            <?php endif; ?>

            <hr>
            <div class="row g-2">
                <div class="col-6">
                    <div class="mini-stat">
                        <div class="label">Total KRS</div>
                        <div class="value"><?= esc($totalKrs) ?></div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="mini-stat">
                        <div class="label">Pesan Masuk</div>
                        <div class="value"><?= esc($totalKontak) ?></div>
                    </div>
                </div>
                <?php if (session('user')['role'] === 'admin'): ?>
                    <div class="col-6">
                        <div class="mini-stat">
                            <div class="label">Pengguna</div>
                            <div class="value"><?= esc($totalUsers) ?></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="mini-stat">
                            <div class="label">Tahun Akademik</div>
                            <div class="value" style="font-size:.95rem;"><?= $tahunAktif ? esc($tahunAktif['tahun']) : '-' ?></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Kartu Rencana Studi</h1>
        <p class="section-sub mb-0">
            <?= $isMhs ? 'Daftar KRS Anda pada setiap tahun akademik.' : 'Seluruh KRS mahasiswa pada sistem.' ?>
        </p>
    </div>
    <?php if ($isMhs && $tahunAktif): ?>
        <a href="<?= base_url('krs/create') ?>" class="btn btn-brand">+ Isi KRS <?= esc($tahunAktif['tahun']) ?> <?= esc($tahunAktif['semester']) ?></a>
    <?php endif; ?>
</div>

<?php if (! $tahunAktif): ?>
    <div class="alert alert-warning small">Belum ada tahun akademik aktif. Pengisian KRS baru belum dapat dilakukan.</div>
<?php endif; ?>

<div class="card-soft p-4">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Tahun Akademik</th>
                    <th style="width:90px;">MK</th>
                    <th style="width:90px;">SKS</th>
                    <th style="width:120px;">Status</th>
                    <th style="width:130px;">Dibuat</th>
                    <th class="text-end" style="width:180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($krs as $row): ?>
                <tr>
                    <td>
                        <div class="fw-semibold small"><?= esc($row['nama_mahasiswa']) ?></div>
                        <div class="text-muted" style="font-size:.72rem;"><?= esc($row['nim']) ?> &middot; <?= esc($row['nama_prodi']) ?></div>
                    </td>
                    <td class="small"><?= esc($row['tahun']) ?> &middot; <?= esc($row['semester']) ?></td>
                    <td><span class="badge badge-soft"><?= esc($row['jumlah_mk']) ?> MK</span></td>
                    <td class="small"><?= esc($row['total_sks']) ?> SKS</td>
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
                    <td class="small text-muted"><?= esc(date('d/m/Y', strtotime((string) $row['created_at']))) ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= base_url('krs/detail/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                        <?php if (! $isMhs || (int) $row['mahasiswa_id'] === (int) session('user')['ref_id']): ?>
                            <?php if (session('user')['role'] !== 'dosen'): ?>
                                <form method="post" action="<?= base_url('krs/delete/' . $row['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus KRS ini beserta seluruh mata kuliah dan nilainya?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $krs): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data KRS.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-3"><?= $pager->links() ?></div>
</div>
<?= $this->endSection() ?>

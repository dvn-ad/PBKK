<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php if (! $identitas): ?>
    <div class="alert alert-warning">Data identitas kampus belum tersedia.</div>
<?php else: ?>
    <div class="hero mb-4">
        <span class="hero-badge">&#127891; Profil Institusi</span>
        <h1 class="display-6 mb-2"><?= esc($identitas['nama_kampus']) ?></h1>
        <p class="lead mb-4">Sistem Informasi Akademik (SIAKAD) &mdash; layanan akademik terpadu untuk mahasiswa, dosen, dan administrator.</p>

        <div class="row g-2 g-md-3" style="max-width: 820px;">
            <div class="col-6 col-md-3"><div class="info-tile"><div class="k">Mahasiswa</div><div class="v"><?= esc($totalMahasiswa ?? 0) ?> orang</div></div></div>
            <div class="col-6 col-md-3"><div class="info-tile"><div class="k">Dosen</div><div class="v"><?= esc($totalDosen ?? 0) ?> orang</div></div></div>
            <div class="col-6 col-md-3"><div class="info-tile"><div class="k">Program Studi</div><div class="v"><?= esc(count($prodi ?? [])) ?> prodi</div></div></div>
            <div class="col-6 col-md-3"><div class="info-tile"><div class="k">Jenjang</div><div class="v">S1 &amp; D3</div></div></div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card-soft p-4 h-100">
                <h2 class="section-title h5 mb-3">Identitas Kampus</h2>
                <dl class="row info-list mb-0">
                    <dt class="col-sm-4">Nama Kampus</dt>
                    <dd class="col-sm-8"><?= esc($identitas['nama_kampus']) ?></dd>

                    <dt class="col-sm-4">Alamat</dt>
                    <dd class="col-sm-8"><?= esc($identitas['alamat']) ?></dd>

                    <dt class="col-sm-4">Telepon</dt>
                    <dd class="col-sm-8"><?= esc($identitas['telepon']) ?></dd>

                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8"><a href="mailto:<?= esc($identitas['email']) ?>"><?= esc($identitas['email']) ?></a></dd>

                    <dt class="col-sm-4">Website</dt>
                    <dd class="col-sm-8"><a href="<?= esc($identitas['website']) ?>" target="_blank" rel="noopener"><?= esc($identitas['website']) ?></a></dd>
                </dl>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card-soft p-4 h-100">
                <h2 class="section-title h6 text-uppercase text-muted mb-3">Program Studi</h2>
                <div class="d-flex flex-column gap-2">
                    <?php foreach ($prodi ?? [] as $p): ?>
                        <div class="d-flex justify-content-between align-items-center border rounded-3 px-3 py-2">
                            <div>
                                <div class="small fw-semibold"><?= esc($p['nama']) ?></div>
                                <div class="text-muted" style="font-size:.72rem;"><?= esc($p['nama_jurusan']) ?></div>
                            </div>
                            <span class="badge text-bg-light border"><?= esc($p['jenjang']) ?></span>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($prodi)): ?>
                        <p class="small text-muted mb-0">Belum ada program studi.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

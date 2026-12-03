<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Isi KRS</h1>
        <p class="section-sub mb-0">Pilih mata kuliah untuk tahun akademik aktif.</p>
    </div>
    <a href="<?= base_url('krs') ?>" class="btn btn-outline-secondary">&larr; Kembali</a>
</div>

<div class="card-soft p-4 mb-4">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="mini-stat">
                <div class="label">Mahasiswa</div>
                <div class="value" style="font-size:.95rem;"><?= esc($mahasiswa['nama']) ?></div>
                <div class="small text-muted"><?= esc($mahasiswa['nim']) ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mini-stat">
                <div class="label">Tahun Akademik Aktif</div>
                <div class="value" style="font-size:.95rem;"><?= esc($tahunAktif['tahun']) ?> &mdash; <?= esc($tahunAktif['semester']) ?></div>
                <div class="small text-muted">Status: <?= esc(ucfirst($tahunAktif['status'])) ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mini-stat">
                <div class="label">Total SKS Dipilih</div>
                <div class="value" id="total-sks">0</div>
                <div class="small text-muted">Maksimal disarankan 24 SKS</div>
            </div>
        </div>
    </div>
</div>

<?php if (! $mataKuliah): ?>
    <div class="alert alert-warning">Belum ada mata kuliah untuk program studi Anda. Hubungi administrator.</div>
<?php else: ?>
    <div class="card-soft p-4">
        <h2 class="h6 fw-bold mb-1">Mata Kuliah Tersedia</h2>
        <p class="section-sub mb-3">Centang mata kuliah yang ingin diambil. Mata kuliah yang sudah tercatat pada KRS tidak ditampilkan.</p>

        <form method="post" action="<?= base_url('krs/store') ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <?php $tersedia = 0; ?>
                <?php foreach ($mataKuliah as $mk): ?>
                    <?php if (in_array((int) $mk['id'], $sudahDiambil, true)) { continue; } ?>
                    <?php $tersedia++; ?>
                    <div class="col-md-6">
                        <label class="krs-check">
                            <input type="checkbox" name="mata_kuliah_ids[]" value="<?= esc($mk['id']) ?>" class="form-check-input mt-1 js-mk" data-sks="<?= esc($mk['sks']) ?>">
                            <span>
                                <span class="mk-kode"><?= esc($mk['kode']) ?> &middot; <?= esc($mk['nama_prodi']) ?> &middot; Semester <?= esc($mk['semester']) ?></span>
                                <span class="mk-nama d-block"><?= esc($mk['nama']) ?></span>
                                <span class="badge text-bg-light border mt-1"><?= esc($mk['sks']) ?> SKS</span>
                            </span>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($tersedia === 0): ?>
                <div class="alert alert-info mb-0 mt-3">Seluruh mata kuliah program studi Anda sudah tercatat pada KRS tahun akademik ini.</div>
            <?php else: ?>
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-brand px-4">Simpan KRS</button>
                    <a href="<?= base_url('krs') ?>" class="btn btn-light border">Batal</a>
                </div>
            <?php endif; ?>
        </form>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const boxes = document.querySelectorAll('.js-mk');
    const total = document.getElementById('total-sks');

    function hitung() {
        let sks = 0;
        boxes.forEach(function (box) {
            if (box.checked) {
                sks += parseInt(box.dataset.sks || '0', 10);
            }
        });
        total.textContent = sks;
    }

    boxes.forEach(function (box) { box.addEventListener('change', hitung); });
    hitung();
})();
</script>
<?= $this->endSection() ?>

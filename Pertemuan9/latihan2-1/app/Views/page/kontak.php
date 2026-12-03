<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Hubungi Kami</h1>
        <p class="section-sub mb-0">Kirim pertanyaan atau masukan. Pesan akan tersimpan pada basis data SIAKAD.</p>
    </div>
    <span class="badge text-bg-light border">Layanan Akademik</span>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-soft p-4">
            <form method="post" action="<?= base_url('kontak') ?>">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama *</label>
                        <input type="text" name="nama" class="form-control" maxlength="100" value="<?= esc(old('nama')) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" maxlength="120" value="<?= esc(old('email')) ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Subjek *</label>
                        <input type="text" name="subjek" class="form-control" maxlength="150" value="<?= esc(old('subjek')) ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Pesan *</label>
                        <textarea name="pesan" rows="6" class="form-control" minlength="10" required><?= esc(old('pesan')) ?></textarea>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-brand px-4">Kirim Pesan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-soft p-4 h-100">
            <h2 class="h6 fw-bold mb-3">Informasi Kontak</h2>
            <?php if ($identitas): ?>
                <p class="small mb-2"><strong><?= esc($identitas['nama_kampus']) ?></strong></p>
                <p class="small text-muted mb-2"><?= esc($identitas['alamat']) ?></p>
                <p class="small mb-2"><strong>Telepon:</strong> <?= esc($identitas['telepon']) ?></p>
                <p class="small mb-2"><strong>Email:</strong> <a href="mailto:<?= esc($identitas['email']) ?>"><?= esc($identitas['email']) ?></a></p>
                <p class="small mb-0"><strong>Website:</strong> <a href="<?= esc($identitas['website']) ?>" target="_blank" rel="noopener"><?= esc($identitas['website']) ?></a></p>
                <hr>
            <?php endif; ?>
            <p class="small mb-2"><strong>Pengembang:</strong> Davin Adiputra Suryolaksana</p>
            <p class="small mb-2"><strong>NRP:</strong> 5025241220</p>
            <p class="small mb-2"><strong>Kelas:</strong> PBKK-C</p>
            <p class="small mb-0"><strong>Prodi:</strong> Teknik Informatika</p>
            <hr>
            <p class="small text-muted mb-0">Pesan yang masuk dapat dilihat oleh administrator melalui dashboard dan basis data <code>kontak</code>.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

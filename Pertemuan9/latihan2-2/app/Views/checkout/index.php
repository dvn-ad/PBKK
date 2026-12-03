<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h4 mb-1">Checkout Pesanan</h1>
        <p class="section-sub mb-0">Lengkapi data pengiriman, lalu buat pesanan.</p>
    </div>
    <a href="<?= base_url('keranjang') ?>" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Keranjang</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-soft p-4">
            <h2 class="h6 fw-bold mb-3">Data Pengiriman</h2>
            <form method="post" action="<?= base_url('checkout') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="nama_penerima">Nama Penerima</label>
                    <input type="text" id="nama_penerima" name="nama_penerima" class="form-control"
                           value="<?= esc(old('nama_penerima', $pembeli['name'] ?? '')) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="telepon">Nomor Telepon</label>
                    <input type="text" id="telepon" name="telepon" class="form-control"
                           value="<?= esc(old('telepon', $pembeli['telepon'] ?? '')) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="alamat">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="4" class="form-control" required><?= esc(old('alamat', $pembeli['alamat'] ?? '')) ?></textarea>
                    <div class="form-text">Sertakan nama jalan, nomor rumah, kelurahan, kota, dan kode pos.</div>
                </div>
                <div class="alert alert-light border small mb-3">
                    Metode pembayaran: <strong>Transfer Bank BCA</strong>. Instruksi lengkap akan ditampilkan setelah pesanan dibuat.
                </div>
                <button class="btn btn-brand w-100 py-2">Buat Pesanan</button>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-soft p-4 summary-card">
            <h2 class="h6 fw-bold mb-3">Ringkasan Pesanan</h2>
            <?php foreach ($items as $item): ?>
                <div class="d-flex justify-content-between gap-2 small mb-2">
                    <span class="text-muted"><?= esc($item['nama']) ?> <span class="text-dark">&times; <?= esc($item['qty']) ?></span></span>
                    <span class="text-nowrap"><?= rupiah($item['subtotal']) ?></span>
                </div>
            <?php endforeach; ?>
            <div class="border-top pt-3 mt-2 d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Total Bayar</span>
                <span class="h5 fw-bold text-primary mb-0"><?= rupiah($total) ?></span>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

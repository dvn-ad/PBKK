<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="section-title h4 mb-1">Pesanan <?= esc($pesanan['kode_invoice']) ?></h1>
        <p class="section-sub mb-0">Dibuat <?= tanggal_indo($pesanan['created_at']) ?> oleh <?= esc($pesanan['nama_user'] ?? '-') ?>.</p>
    </div>
    <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-outline-secondary btn-sm">&larr; Semua Pesanan</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-soft p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Rincian Barang</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr><th>Produk</th><th class="text-end">Harga</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($item['nama_produk']) ?></td>
                            <td class="text-end small"><?= rupiah($item['harga']) ?></td>
                            <td class="text-center"><?= esc($item['qty']) ?></td>
                            <td class="text-end"><?= rupiah($item['subtotal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total</th>
                            <th class="text-end fs-6"><?= rupiah($pesanan['total']) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card-soft p-4">
            <h2 class="h6 fw-bold mb-3">Informasi Pengiriman</h2>
            <div class="row g-3 small">
                <div class="col-sm-6">
                    <div class="text-muted">Nama Penerima</div>
                    <div class="fw-semibold"><?= esc($pesanan['nama_penerima']) ?></div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Telepon</div>
                    <div class="fw-semibold"><?= esc($pesanan['telepon']) ?></div>
                </div>
                <div class="col-12">
                    <div class="text-muted">Alamat</div>
                    <div class="fw-semibold"><?= nl2br(esc($pesanan['alamat'])) ?></div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Email Pemesan</div>
                    <div class="fw-semibold"><?= esc($pesanan['email_user'] ?? '-') ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-soft p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Status Pesanan</h2>
            <div class="mb-3 text-center"><?= status_badge($pesanan['status']) ?></div>
            <form method="post" action="<?= base_url('admin/pesanan/status/' . $pesanan['id']) ?>">
                <?= csrf_field() ?>
                <label class="form-label" for="status">Ubah Status</label>
                <select id="status" name="status" class="form-select mb-3">
                    <?php foreach (['pending' => 'Menunggu Pembayaran', 'dibayar' => 'Sudah Dibayar', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai'] as $key => $label): ?>
                        <option value="<?= esc($key) ?>" <?= $pesanan['status'] === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-brand w-100">Simpan Status</button>
            </form>
        </div>

        <div class="card-soft p-4">
            <h2 class="h6 fw-bold mb-2">Ringkasan</h2>
            <div class="d-flex justify-content-between small mb-2">
                <span class="text-muted">Kode Invoice</span>
                <span class="fw-semibold"><?= esc($pesanan['kode_invoice']) ?></span>
            </div>
            <div class="d-flex justify-content-between small mb-2">
                <span class="text-muted">Jumlah Item</span>
                <span><?= esc(array_sum(array_column($items, 'qty'))) ?> barang</span>
            </div>
            <div class="d-flex justify-content-between small mb-2">
                <span class="text-muted">Tanggal</span>
                <span><?= tanggal_indo($pesanan['created_at'], false) ?></span>
            </div>
            <div class="border-top pt-2 mt-2 d-flex justify-content-between">
                <span class="fw-semibold">Total</span>
                <span class="fw-bold text-primary"><?= rupiah($pesanan['total']) ?></span>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

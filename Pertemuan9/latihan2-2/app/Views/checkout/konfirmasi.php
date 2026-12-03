<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="text-center mb-4">
    <div class="success-mark mb-2">&#10003;</div>
    <h1 class="section-title h4 mb-1">Pesanan Berhasil Dibuat</h1>
    <p class="section-sub mb-0">Terima kasih! Silakan selesaikan pembayaran sesuai instruksi di bawah.</p>
</div>

<div class="row g-4 justify-content-center">
    <div class="col-lg-8">
        <div class="card-soft p-4 mb-4">
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="text-muted small">Kode Invoice</div>
                    <div class="fw-bold"><?= esc($pesanan['kode_invoice']) ?></div>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <div class="text-muted small">Status</div>
                    <?= status_badge($pesanan['status']) ?>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted small">Tanggal</div>
                    <div class="fw-semibold"><?= tanggal_indo($pesanan['created_at']) ?></div>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <div class="text-muted small">Total Pembayaran</div>
                    <div class="h5 fw-bold text-primary mb-0"><?= rupiah($pesanan['total']) ?></div>
                </div>
            </div>
        </div>

        <div class="card-soft p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Instruksi Pembayaran</h2>
            <p class="small text-muted">Transfer sebesar <strong><?= rupiah($pesanan['total']) ?></strong> ke rekening berikut:</p>
            <div class="bank-box mb-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="small text-muted">Bank BCA</div>
                        <div class="bank-number">1234567890</div>
                        <div class="small">a.n. Toko Online PBKK</div>
                    </div>
                    <div class="text-end">
                        <span class="badge text-bg-light border"><?= esc($pesanan['kode_invoice']) ?></span>
                    </div>
                </div>
            </div>
            <ol class="small text-muted mb-0">
                <li>Lakukan transfer sesuai nominal tepat hingga digit terakhir.</li>
                <li>Simpan bukti transfer untuk keperluan verifikasi.</li>
                <li>Klik tombol "Saya Sudah Bayar" di bawah ini.</li>
                <li>Admin akan memverifikasi dan memproses pesanan Anda.</li>
            </ol>
        </div>

        <div class="card-soft p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Rincian Barang</h2>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr><th>Produk</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= esc($item['nama_produk']) ?></div>
                                <div class="small text-muted"><?= rupiah($item['harga']) ?> / unit</div>
                            </td>
                            <td class="text-center"><?= esc($item['qty']) ?></td>
                            <td class="text-end"><?= rupiah($item['subtotal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2" class="text-end">Total</th>
                            <th class="text-end"><?= rupiah($pesanan['total']) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <a href="<?= base_url('invoice/' . $pesanan['kode_invoice']) ?>" class="btn btn-outline-secondary">Lihat Invoice</a>
            <?php if ($pesanan['status'] === 'pending'): ?>
                <form method="post" action="<?= base_url('checkout/bayar/' . $pesanan['kode_invoice']) ?>"
                      onsubmit="return confirm('Konfirmasi bahwa Anda sudah melakukan pembayaran?');">
                    <?= csrf_field() ?>
                    <button class="btn btn-brand">Saya Sudah Bayar</button>
                </form>
            <?php endif; ?>
            <a href="<?= base_url('katalog') ?>" class="btn btn-outline-secondary">Lanjut Belanja</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="section-title h4 mb-1">Invoice <?= esc($pesanan['kode_invoice']) ?></h1>
        <p class="section-sub mb-0">Diterbitkan <?= tanggal_indo($pesanan['created_at']) ?></p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('invoice') ?>" class="btn btn-outline-secondary btn-sm">&larr; Semua Invoice</a>
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()">&#128424; Cetak</button>
    </div>
</div>

<div class="card-soft p-4 invoice-sheet">
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="brand-mark">&#128722;</span>
                <div>
                    <div class="fw-bold">Toko Online PBKK</div>
                    <div class="small text-muted">Teknik Informatika &middot; ITS Surabaya</div>
                </div>
            </div>
            <div class="small text-muted">Email: toko@pbkk.test &middot; Telp: 031-1234567</div>
        </div>
        <div class="col-md-6 text-md-end">
            <div class="text-muted small">Kode Invoice</div>
            <div class="h5 fw-bold mb-1"><?= esc($pesanan['kode_invoice']) ?></div>
            <?= status_badge($pesanan['status']) ?>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="invoice-label">Dikirim Kepada</div>
            <div class="fw-semibold"><?= esc($pesanan['nama_penerima']) ?></div>
            <div class="small text-muted"><?= nl2br(esc($pesanan['alamat'])) ?></div>
            <div class="small text-muted">Telp: <?= esc($pesanan['telepon']) ?></div>
        </div>
        <div class="col-md-6 text-md-end">
            <div class="invoice-label">Tanggal Pesanan</div>
            <div class="fw-semibold"><?= tanggal_indo($pesanan['created_at']) ?></div>
            <div class="invoice-label mt-2">Metode Pembayaran</div>
            <div class="fw-semibold">Transfer Bank BCA</div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($item['nama_produk']) ?></td>
                    <td class="text-end"><?= rupiah($item['harga']) ?></td>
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

    <?php if ($pesanan['status'] === 'pending'): ?>
        <div class="alert alert-warning small mt-3 mb-0">
            <div class="fw-semibold mb-1">Menunggu Pembayaran</div>
            Transfer <strong><?= rupiah($pesanan['total']) ?></strong> ke BCA <strong>1234567890</strong>
            a.n. Toko Online PBKK, lalu konfirmasi pembayaran.
        </div>
    <?php elseif ($pesanan['status'] === 'dibayar'): ?>
        <div class="alert alert-info small mt-3 mb-0">Pembayaran telah dikonfirmasi. Pesanan sedang disiapkan.</div>
    <?php elseif ($pesanan['status'] === 'dikirim'): ?>
        <div class="alert alert-primary small mt-3 mb-0">Pesanan sedang dalam pengiriman.</div>
    <?php else: ?>
        <div class="alert alert-success small mt-3 mb-0">Pesanan telah selesai. Terima kasih telah berbelanja!</div>
    <?php endif; ?>
</div>

<?php if ($pesanan['status'] === 'pending'): ?>
    <div class="d-flex justify-content-end mt-3 no-print">
        <form method="post" action="<?= base_url('checkout/bayar/' . $pesanan['kode_invoice']) ?>"
              onsubmit="return confirm('Konfirmasi bahwa Anda sudah melakukan pembayaran?');">
            <?= csrf_field() ?>
            <button class="btn btn-brand">Saya Sudah Bayar</button>
        </form>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

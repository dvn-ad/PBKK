<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h4 mb-1">Invoice Saya</h1>
        <p class="section-sub mb-0">Riwayat pesanan dan status pembayaran Anda.</p>
    </div>
    <a href="<?= base_url('katalog') ?>" class="btn btn-brand btn-sm">Belanja Lagi</a>
</div>

<?php if ($pesanan === []): ?>
    <div class="card-soft p-5 text-center">
        <div class="display-5 mb-2">&#129534;</div>
        <h2 class="h5 fw-bold">Belum ada invoice</h2>
        <p class="text-muted mb-3">Invoice akan muncul setelah Anda menyelesaikan checkout.</p>
        <a href="<?= base_url('katalog') ?>" class="btn btn-brand">Mulai Belanja</a>
    </div>
<?php else: ?>
    <div class="card-soft overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Invoice</th>
                        <th>Tanggal</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($pesanan as $row): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($row['kode_invoice']) ?></td>
                        <td class="small text-muted"><?= tanggal_indo($row['created_at']) ?></td>
                        <td class="text-end fw-semibold"><?= rupiah($row['total']) ?></td>
                        <td class="text-center"><?= status_badge($row['status']) ?></td>
                        <td class="text-end">
                            <a href="<?= base_url('invoice/' . $row['kode_invoice']) ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

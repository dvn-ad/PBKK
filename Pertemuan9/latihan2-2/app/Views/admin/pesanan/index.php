<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h4 mb-1">Kelola Pesanan</h1>
        <p class="section-sub mb-0">Pantau pesanan masuk dan perbarui statusnya.</p>
    </div>
</div>

<div class="category-pills mb-3">
    <?php
    $tabs = ['' => 'Semua', 'pending' => 'Pending', 'dibayar' => 'Dibayar', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai'];
    ?>
    <?php foreach ($tabs as $key => $label): ?>
        <a href="<?= base_url('admin/pesanan' . ($key !== '' ? '?status=' . $key : '')) ?>"
           class="category-pill <?= $statusAktif === $key ? 'active' : '' ?>"><?= esc($label) ?></a>
    <?php endforeach; ?>
</div>

<div class="card-soft overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Pemesan</th>
                    <th>Penerima</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($pesanan as $row): ?>
                <tr>
                    <td>
                        <a href="<?= base_url('admin/pesanan/detail/' . $row['id']) ?>" class="fw-semibold">
                            <?= esc($row['kode_invoice']) ?>
                        </a>
                        <div class="small text-muted"><?= tanggal_indo($row['created_at']) ?></div>
                    </td>
                    <td>
                        <div class="small fw-semibold"><?= esc($row['nama_user'] ?? '-') ?></div>
                        <div class="small text-muted"><?= esc($row['email_user'] ?? '-') ?></div>
                    </td>
                    <td class="small">
                        <?= esc($row['nama_penerima']) ?>
                        <div class="text-muted"><?= esc($row['telepon']) ?></div>
                    </td>
                    <td class="text-end fw-semibold"><?= rupiah($row['total']) ?></td>
                    <td class="text-center"><?= status_badge($row['status']) ?></td>
                    <td class="text-end">
                        <a href="<?= base_url('admin/pesanan/detail/' . $row['id']) ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($pesanan === []): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada pesanan pada filter ini.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

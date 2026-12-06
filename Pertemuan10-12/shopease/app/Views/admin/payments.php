<?= $this->extend('layouts/admin_main') ?>
<?= $this->section('content') ?>

<?php if (empty($payments)): ?>
    <div class="text-center py-4">
        <p>Tidak ada pembayaran yang menunggu verifikasi.</p>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No. Order</th>
                    <th>Pelanggan</th>
                    <th>Jumlah</th>
                    <th>Bukti</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                    <tr>
                        <td><?= esc($p['order_number'] ?? $p['order_id']) ?></td>
                        <td><?= esc($p['user_name'] ?? '-') ?></td>
                        <td>Rp <?= number_format($p['amount'], 0, ',', '.') ?></td>
                        <td>
                            <?php if ($p['proof_file']): ?>
                                <a href="/<?= esc($p['proof_file']) ?>" target="_blank">Lihat Bukti</a>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form action="/admin/payments/verify/<?= $p['id'] ?>" method="POST" class="d-inline">
                                <button type="submit" name="action" value="approve" class="btn btn-sm btn-success">Setujui</button>
                                <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger">Tolak</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

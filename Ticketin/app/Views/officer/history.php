<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Riwayat Check-in</h2>
</div>
<?php if (empty($check_ins)): ?>
    <div class="text-center text-muted py-4">Belum ada data check-in.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr><th>Waktu</th><th>Kode Tiket</th><th>Peserta</th><th>Acara</th><th>Petugas</th></tr>
            </thead>
            <tbody>
                <?php foreach ($check_ins as $c): ?>
                <tr>
                    <td><?= esc($c['checkin_time']) ?></td>
                    <td><?= esc($c['ticket_code']) ?></td>
                    <td><?= esc($c['attendee_name'] ?? '-') ?></td>
                    <td><?= esc($c['event_name'] ?? '-') ?></td>
                    <td><?= esc($c['officer_name'] ?? '-') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<a href="/officer/dashboard" class="btn btn-outline-primary">Kembali</a>
<?= $this->endSection() ?>

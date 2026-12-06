<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2>Laporan Kehadiran</h2>
<form method="get" class="row g-3 mb-4" action="/admin/reports/attendance">
    <div class="col-md-3">
        <label class="form-label">Dari Tanggal</label>
        <input type="date" name="start_date" class="form-control" value="<?= esc($startDate) ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Sampai Tanggal</label>
        <input type="date" name="end_date" class="form-control" value="<?= esc($endDate) ?>">
    </div>
    <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-primary w-100">Tampilkan</button>
    </div>
</form>
<?php if (empty($attendance)): ?>
    <div class="text-center text-muted py-4">Tidak ada data kehadiran.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr><th>Waktu Check-in</th><th>Kode Tiket</th><th>Peserta</th><th>Acara</th><th>Petugas</th></tr>
            </thead>
            <tbody>
                <?php foreach ($attendance as $a): ?>
                <tr>
                    <td><?= esc($a['checkin_time']) ?></td>
                    <td><strong><?= esc($a['ticket_code']) ?></strong></td>
                    <td><?= esc($a['attendee_name'] ?? '-') ?></td>
                    <td><?= esc($a['event_name'] ?? '-') ?></td>
                    <td><?= esc($a['officer_name'] ?? '-') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<a href="/admin/reports" class="btn btn-outline-primary">Kembali</a>
<?= $this->endSection() ?>

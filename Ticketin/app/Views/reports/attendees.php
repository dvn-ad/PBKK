<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2>Daftar Peserta</h2>
<form method="get" class="row g-3 mb-4">
    <div class="col-md-4">
        <label class="form-label">Acara</label>
        <select name="event_id" class="form-select">
            <option value="0">Semua Acara</option>
            <?php foreach ($events as $ev): ?>
                <option value="<?= (int) $ev['id'] ?>" <?= (int) $eventId === (int) $ev['id'] ? 'selected' : '' ?>><?= esc($ev['event_name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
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
<?php if (empty($attendees)): ?>
    <div class="text-center text-muted py-4">Tidak ada data peserta.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr><th>Kode Tiket</th><th>Peserta</th><th>Email</th><th>Acara</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach ($attendees as $a): ?>
                <tr>
                    <td><strong><?= esc($a['ticket_code']) ?></strong></td>
                    <td><?= esc($a['attendee_name'] ?? '-') ?></td>
                    <td><?= esc($a['attendee_email'] ?? '-') ?></td>
                    <td><?= esc($a['event_name'] ?? '-') ?></td>
                    <td><span class="badge bg-<?= $a['status'] === 'Valid' ? 'success' : 'secondary' ?>"><?= esc($a['status']) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<a href="/admin/reports" class="btn btn-outline-primary">Kembali</a>
<?= $this->endSection() ?>

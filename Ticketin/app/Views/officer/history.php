<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Riwayat Check-in</h2>
        <p class="text-muted mb-0">Daftar seluruh tiket yang telah divalidasi oleh petugas.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="/officer/dashboard" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Dashboard</a>
        <a href="/officer/validate" class="btn btn-primary"><i class="bi bi-patch-check me-1"></i> Validasi Tiket</a>
    </div>
</div>

<div class="card overflow-hidden">
    <?php if (empty($check_ins)): ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-clock-history fs-1 mb-2 d-block"></i>
            Belum ada data check-in.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Waktu Check-in</th>
                        <th>Kode Tiket</th>
                        <th>Peserta</th>
                        <th>Acara</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($check_ins as $c): ?>
                    <tr>
                        <td><?= esc($c['checkin_time']) ?></td>
                        <td><span class="badge bg-light text-dark border font-monospace"><?= esc($c['ticket_code']) ?></span></td>
                        <td class="fw-medium"><?= esc($c['attendee_name'] ?? '-') ?></td>
                        <td><?= esc($c['event_name'] ?? '-') ?></td>
                        <td><?= esc($c['officer_name'] ?? '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

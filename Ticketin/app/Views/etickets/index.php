<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2>Tiket Saya</h2>
<?php if (empty($tickets)): ?>
    <div class="text-center text-muted py-4">Belum ada tiket.</div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        <?php foreach ($tickets as $t): ?>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <div class="text-center mb-2">
                        <img src="<?= esc($t['qr_data_url']) ?>" alt="QR <?= esc($t['ticket_code']) ?>" style="width:120px;height:120px;">
                    </div>
                    <h5 class="card-title"><?= esc($t['ticket_name'] ?? '-') ?></h5>
                    <p class="card-text small text-muted">
                        <i class="bi bi-tag"></i> <?= esc($t['ticket_code']) ?> |
                        <i class="bi bi-calendar-event"></i> <?= esc($t['event_name'] ?? '-') ?>
                    </p>
                    <p class="card-text small text-muted">
                        <i class="bi bi-person"></i> <?= esc($t['attendee_name'] ?? '-') ?>
                    </p>
                    <span class="badge bg-<?= $t['status'] === 'Valid' ? 'success' : 'secondary' ?> mb-2"><?= esc($t['status']) ?></span>
                    <a href="/customer/tickets/<?= esc($t['ticket_code']) ?>/pdf" class="btn btn-outline-primary w-100 btn-sm mt-auto">Unduh PDF</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

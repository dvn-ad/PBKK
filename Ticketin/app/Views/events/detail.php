<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php if (!$event): ?>
    <div class="text-center text-muted py-4">Acara tidak ditemukan.</div>
<?php else: ?>
<div class="row mb-4">
    <div class="col-md-4">
        <?php if ($event['poster']): ?>
            <img src="<?= base_url($event['poster']) ?>" class="img-fluid rounded" alt="<?= esc($event['event_name']) ?>">
        <?php else: ?>
            <div class="bg-light d-flex align-items-center justify-content-center rounded p-4" style="height:300px;">
                <span class="text-muted">Tanpa Poster</span>
            </div>
        <?php endif; ?>
    </div>
    <div class="col-md-8">
        <h2><?= esc($event['event_name']) ?></h2>
        <p class="text-muted"><?= esc($event['description'] ?? '-') ?></p>
        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item"><i class="bi bi-calendar-event"></i> <strong>Tanggal:</strong> <?= esc($event['event_date']) ?></li>
            <li class="list-group-item"><i class="bi bi-clock"></i> <strong>Waktu:</strong> <?= esc(substr($event['start_time'], 0, 5)) ?> <?= $event['end_time'] ? 's/d ' . esc(substr($event['end_time'], 0, 5)) : '' ?></li>
            <li class="list-group-item"><i class="bi bi-geo-alt"></i> <strong>Lokasi:</strong> <?= esc($event['venue']) ?>, <?= esc($event['address'] ?? '-') ?></li>
            <li class="list-group-item"><i class="bi bi-tag"></i> <strong>Kategori:</strong> <?= esc($event['category_name'] ?? '-') ?></li>
            <li class="list-group-item"><i class="bi bi-person"></i> <strong>Penyelenggara:</strong> <?= esc($event['organizer_name'] ?? '-') ?></li>
        </ul>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <h4 class="mb-3">Kategori Tiket</h4>
        <?php if (empty($event['ticket_categories'])): ?>
            <div class="text-muted">Belum ada kategori tiket.</div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-md-3 g-3">
                <?php foreach ($event['ticket_categories'] as $tc): ?>
                <div class="col">
                    <div class="card h-100 border-<?= ($tc['sold_qty'] >= $tc['quota']) ? 'danger' : 'primary' ?>">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title"><?= esc($tc['ticket_name']) ?></h5>
                                <?php
                                $available = max(0, (int)$tc['quota'] - (int)$tc['reserved_qty'] - (int)$tc['sold_qty']);
                                ?>
                                <span class="badge bg-<?= ($available <= 0) ? 'danger' : 'success' ?>">
                                    <?= ($available <= 0) ? 'Habis' : $available . ' Tersisa' ?>
                                </span>
                            </div>
                            <div class="fs-5 fw-bold mb-3">Rp<?= number_format($tc['price'], 0, ',', '.') ?></div>
                            <?php if ($tc['sold_qty'] >= $tc['quota']): ?>
                                <button class="btn btn-outline-secondary w-100" disabled>Stok Habis</button>
                            <?php else: ?>
                                <a href="/events/<?= $event['id'] ?>/book?ticket_category_id=<?= $tc['id'] ?>" class="btn btn-primary w-100">Pesan</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>

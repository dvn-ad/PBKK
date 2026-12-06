<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Daftar Acara</h2>
    <a href="/events" class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari Acara</a>
</div>

<?php if (empty($events)): ?>
    <div class="text-center text-muted py-4">Belum ada acara yang tersedia.</div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($events as $event): ?>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <?php if ($event['poster']): ?>
                    <img src="<?= base_url($event['poster']) ?>" class="card-img-top" alt="<?= esc($event['event_name']) ?>" style="height:180px; object-fit:cover;">
                <?php else: ?>
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:180px;">
                        <span class="text-muted">Tanpa Poster</span>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?= esc($event['event_name']) ?></h5>
                    <p class="card-text small text-muted mb-2">
                        <i class="bi bi-calendar-event"></i> <?= esc($event['event_date']) ?> |
                        <i class="bi bi-geo-alt"></i> <?= esc($event['venue']) ?>
                    </p>
                    <?php if (!empty($event['ticket_categories'])): ?>
                        <div class="mb-2">
                            <?php foreach (array_slice($event['ticket_categories'], 0, 3) as $tc): ?>
                                <span class="badge bg-primary"><?= esc($tc['ticket_name']) ?> Rp<?= number_format($tc['price'], 0, ',', '.') ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <a href="/events/<?= esc($event['slug']) ?>" class="btn btn-primary w-100 btn-sm">Pesan Tiket</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>

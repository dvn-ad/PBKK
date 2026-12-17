<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Katalog Acara</h2>
        <p class="text-muted mb-0">Temukan acara seminar, workshop, konser, dan festival yang tersedia.</p>
    </div>
    <?php if (!empty($events)): ?>
        <span class="badge rounded-pill bg-primary-subtle text-primary fs-6 px-3 py-2">
            <?= count($events) ?> Acara Tersedia
        </span>
    <?php endif; ?>
</div>

<form method="get" action="/events" class="mb-4">
    <div class="input-group">
        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
        <input type="text" name="q" class="form-control" placeholder="Cari nama acara atau lokasi..." value="<?= esc($keyword ?? '') ?>">
        <button type="submit" class="btn btn-primary">Cari</button>
        <?php if (!empty($keyword)): ?>
            <a href="/events" class="btn btn-outline-secondary">Reset</a>
        <?php endif; ?>
    </div>
</form>

<?php if (empty($events)): ?>
    <div class="card p-5 text-center text-muted">
        <i class="bi bi-calendar-x fs-1 mb-2"></i>
        <?php if (!empty($keyword)): ?>
            <div>Tidak ada acara yang cocok dengan pencarian "<strong><?= esc($keyword) ?></strong>".</div>
        <?php else: ?>
            <div>Belum ada acara yang tersedia.</div>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($events as $event): ?>
        <div class="col">
            <div class="card event-card h-100">
                <div class="poster-wrap">
                    <?php if ($event['poster']): ?>
                        <img src="<?= base_url($event['poster']) ?>" class="w-100 event-poster" alt="<?= esc($event['event_name']) ?>">
                    <?php else: ?>
                        <div class="w-100 event-poster d-flex flex-column align-items-center justify-content-center text-muted">
                            <i class="bi bi-image fs-2 mb-1"></i>
                            <small>Tanpa Poster</small>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-body d-flex flex-column p-4">
                    <div class="mb-2">
                        <span class="badge rounded-pill bg-primary-subtle text-primary">
                            <i class="bi bi-calendar-event me-1"></i><?= esc($event['event_date']) ?>
                        </span>
                    </div>
                    <h5 class="card-title fw-bold mb-2"><?= esc($event['event_name']) ?></h5>
                    <p class="card-text small text-muted mb-3">
                        <i class="bi bi-geo-alt me-1 text-danger"></i><?= esc($event['venue']) ?>
                    </p>
                    <?php if (!empty($event['ticket_categories'])): ?>
                        <?php
                        $prices = array_column($event['ticket_categories'], 'price');
                        $minPrice = min($prices);
                        ?>
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            <?php foreach (array_slice($event['ticket_categories'], 0, 3) as $tc): ?>
                                <span class="badge bg-light text-dark border fw-medium"><?= esc($tc['ticket_name']) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="mb-3">
                            <div class="small text-muted">Mulai dari</div>
                            <div class="fs-5 fw-bold text-primary">Rp<?= number_format($minPrice, 0, ',', '.') ?></div>
                        </div>
                    <?php endif; ?>
                    <a href="/events/<?= esc($event['slug']) ?>" class="btn btn-primary w-100 mt-auto">
                        <i class="bi bi-ticket-perforated me-1"></i> Lihat Detail &amp; Pesan
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

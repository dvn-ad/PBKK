<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row mb-5">
    <div class="col-12">
        <div class="card">
            <div class="card-body p-4 p-md-5 text-center">
                <h1 class="display-5 fw-bold text-primary mb-3">TIKETIN</h1>
                <p class="text-muted mb-4">Platform pemesanan tiket online untuk seminar, konser, workshop, festival, dan kegiatan komunitas.</p>
                <a href="/events" class="btn btn-primary px-4 py-2">Lihat Semua Acara</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <h3 class="mb-3">Acara Populer</h3>
        <?php if (empty($events)): ?>
            <div class="text-center text-muted py-4">Belum ada acara yang dipublikasikan.</div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <?php foreach ($events as $event): ?>
                <div class="col">
                    <div class="card h-100">
                        <?php if ($event['poster']): ?>
                            <img src="<?= base_url($event['poster']) ?>" class="card-img-top" alt="<?= esc($event['event_name']) ?>" style="height:200px; object-fit:cover;">
                        <?php else: ?>
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:200px;">
                                <span class="text-muted">Tanpa Poster</span>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= esc($event['event_name']) ?></h5>
                            <p class="card-text small text-muted">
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
                            <a href="/events/<?= esc($event['slug']) ?>" class="btn btn-outline-primary w-100 btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

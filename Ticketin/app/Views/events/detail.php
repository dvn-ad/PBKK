<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php if (!$event): ?>
    <div class="card p-5 text-center text-muted">
        <i class="bi bi-exclamation-circle fs-1 mb-2"></i>
        <div>Acara tidak ditemukan.</div>
        <a href="/events" class="btn btn-outline-primary mt-3 mx-auto">Kembali ke Katalog</a>
    </div>
<?php else: ?>
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="/">Beranda</a></li>
            <li class="breadcrumb-item"><a href="/events">Acara</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($event['event_name']) ?></li>
        </ol>
    </nav>

    <div class="card p-3 p-md-4 mb-4">
        <div class="row g-4 align-items-start">
            <div class="col-md-5 col-lg-4">
                <?php if ($event['poster']): ?>
                    <img src="<?= base_url($event['poster']) ?>" class="img-fluid rounded-4 w-100 shadow-sm" alt="<?= esc($event['event_name']) ?>" style="object-fit:cover;max-height:380px;">
                <?php else: ?>
                    <div class="bg-light d-flex flex-column align-items-center justify-content-center rounded-4 p-4 text-muted" style="height:300px;">
                        <i class="bi bi-image fs-1 mb-2"></i>
                        <span>Tanpa Poster</span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-7 col-lg-8">
                <div class="mb-2">
                    <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">
                        <i class="bi bi-tag me-1"></i><?= esc($event['category_name'] ?? 'Acara') ?>
                    </span>
                </div>
                <h2 class="fw-bold mb-2"><?= esc($event['event_name']) ?></h2>
                <p class="text-muted mb-4"><?= esc($event['description'] ?? '-') ?></p>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="small text-muted mb-1"><i class="bi bi-calendar-event text-primary me-1"></i> Tanggal</div>
                            <div class="fw-semibold"><?= esc($event['event_date']) ?></div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="small text-muted mb-1"><i class="bi bi-clock text-primary me-1"></i> Waktu</div>
                            <div class="fw-semibold">
                                <?= esc(substr($event['start_time'], 0, 5)) ?>
                                <?= $event['end_time'] ? '– ' . esc(substr($event['end_time'], 0, 5)) : '' ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="small text-muted mb-1"><i class="bi bi-geo-alt text-danger me-1"></i> Lokasi</div>
                            <div class="fw-semibold"><?= esc($event['venue']) ?></div>
                            <div class="small text-muted"><?= esc($event['address'] ?? '-') ?></div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="small text-muted mb-1"><i class="bi bi-person-badge text-primary me-1"></i> Penyelenggara</div>
                            <div class="fw-semibold"><?= esc($event['organizer_name'] ?? '-') ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div>
        <h4 class="fw-bold mb-3"><i class="bi bi-ticket-perforated text-primary me-2"></i>Kategori Tiket</h4>
        <?php if (empty($event['ticket_categories'])): ?>
            <div class="card p-4 text-muted">Belum ada kategori tiket yang tersedia untuk acara ini.</div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-md-3 g-3">
                <?php foreach ($event['ticket_categories'] as $tc): ?>
                    <?php
                    $available = max(0, (int) $tc['quota'] - (int) $tc['reserved_qty'] - (int) $tc['sold_qty']);
                    $isSoldOut = $available <= 0;
                    ?>
                    <div class="col">
                        <div class="card h-100 <?= $isSoldOut ? 'border-danger-subtle' : 'border-primary-subtle' ?>">
                            <div class="card-body d-flex flex-column p-4">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                    <h5 class="card-title fw-bold mb-0"><?= esc($tc['ticket_name']) ?></h5>
                                    <span class="badge rounded-pill <?= $isSoldOut ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' ?>">
                                        <?= $isSoldOut ? 'Habis' : $available . ' tersisa' ?>
                                    </span>
                                </div>
                                <div class="fs-4 fw-bold text-primary mb-1">
                                    Rp<?= number_format($tc['price'], 0, ',', '.') ?>
                                </div>
                                <div class="small text-muted mb-4">Kuota total: <?= (int) $tc['quota'] ?> tiket</div>

                                <?php if ($isSoldOut): ?>
                                    <button class="btn btn-outline-secondary w-100 mt-auto" disabled>Stok Habis</button>
                                <?php else: ?>
                                    <a href="/customer/events/<?= (int) $event['id'] ?>/book?ticket_category_id=<?= (int) $tc['id'] ?>" class="btn btn-primary w-100 mt-auto">
                                        <i class="bi bi-cart-plus me-1"></i> Pesan Tiket
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

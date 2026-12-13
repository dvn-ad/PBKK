<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="hero-banner p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4 position-relative" style="z-index:1;">
        <div class="col-lg-7">
            <span class="hero-pill mb-3">
                <i class="bi bi-stars text-warning"></i> Platform Pemesanan Tiket Online
            </span>
            <h1 class="display-5 fw-bold mb-3" style="letter-spacing:-0.02em;">
                Temukan &amp; Pesan Tiket Acara Favoritmu dengan Mudah
            </h1>
            <p class="lead mb-4" style="color:rgba(255,255,255,0.86);font-size:1.05rem;">
                Jelajahi seminar, konser, workshop, dan festival pilihan. Pemesanan cepat dengan reservasi stok otomatis dan e-ticket digital bernomor unik.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="/events" class="btn btn-accent btn-lg px-4">
                    <i class="bi bi-compass me-2"></i>Jelajahi Acara
                </a>
                <?php if (!session()->get('isLoggedIn')): ?>
                    <a href="/register" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-person-plus me-2"></i>Buat Akun
                    </a>
                <?php else: ?>
                    <a href="/customer/tickets" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-ticket-perforated me-2"></i>Tiket Saya
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-5 d-none d-lg-block">
            <div class="p-4 rounded-4" style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.18);">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="icon-badge bg-warning text-dark">
                        <i class="bi bi-ticket-detailed-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="fw-bold">E-Ticket Instan</div>
                        <small style="color:rgba(255,255,255,0.78);">Kode tiket unik langsung tersedia di akun Anda</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="icon-badge bg-light text-primary">
                        <i class="bi bi-shield-check fs-4"></i>
                    </div>
                    <div>
                        <div class="fw-bold">Anti Overselling</div>
                        <small style="color:rgba(255,255,255,0.78);">Stok dikunci otomatis dengan transaksi database</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-badge" style="background:rgba(56,189,248,0.22);color:#fff;">
                        <i class="bi bi-patch-check fs-4"></i>
                    </div>
                    <div>
                        <div class="fw-bold">Validasi Cepat</div>
                        <small style="color:rgba(255,255,255,0.78);">Check-in aman menggunakan kode tiket unik</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="row g-3 mb-5">
    <div class="col-md-4">
        <div class="feature-chip">
            <div class="icon-badge bg-primary-subtle text-primary"><i class="bi bi-lightning-charge-fill fs-5"></i></div>
            <div>
                <div class="fw-bold">Pemesanan Cepat</div>
                <div class="small text-muted">Pilih acara &amp; kategori tiket dalam hitungan menit.</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="feature-chip">
            <div class="icon-badge bg-success-subtle text-success"><i class="bi bi-ticket-perforated-fill fs-5"></i></div>
            <div>
                <div class="fw-bold">E-Ticket Digital</div>
                <div class="small text-muted">Unduh tiket digital dengan kode unik terverifikasi.</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="feature-chip">
            <div class="icon-badge bg-warning-subtle text-warning"><i class="bi bi-lock-fill fs-5"></i></div>
            <div>
                <div class="fw-bold">Transaksi Aman</div>
                <div class="small text-muted">Batas pembayaran jelas &amp; status booking transparan.</div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h3 class="fw-bold mb-1">Acara Populer</h3>
            <p class="text-muted mb-0">Pilihan acara terbaru yang siap dipesan sekarang.</p>
        </div>
        <a href="/events" class="btn btn-outline-primary btn-sm px-3">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <?php if (empty($events)): ?>
        <div class="card p-5 text-center text-muted">
            <i class="bi bi-calendar-x fs-1 mb-2"></i>
            <div>Belum ada acara yang dipublikasikan.</div>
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
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            <span class="badge rounded-pill bg-primary-subtle text-primary">
                                <i class="bi bi-calendar-event me-1"></i><?= esc($event['event_date']) ?>
                            </span>
                        </div>
                        <h5 class="card-title fw-bold mb-2"><?= esc($event['event_name']) ?></h5>
                        <p class="card-text small text-muted mb-3">
                            <i class="bi bi-geo-alt me-1 text-danger"></i><?= esc($event['venue']) ?>
                        </p>
                        <?php if (!empty($event['ticket_categories'])): ?>
                            <div class="d-flex flex-wrap gap-1 mb-3">
                                <?php foreach (array_slice($event['ticket_categories'], 0, 3) as $tc): ?>
                                    <span class="badge bg-light text-dark border fw-medium">
                                        <?= esc($tc['ticket_name']) ?> &middot; Rp<?= number_format($tc['price'], 0, ',', '.') ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <a href="/events/<?= esc($event['slug']) ?>" class="btn btn-outline-primary w-100 mt-auto">
                            Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?= $this->endSection() ?>

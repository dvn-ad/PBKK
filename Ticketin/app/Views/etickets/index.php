<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Tiket Saya</h2>
        <p class="text-muted mb-0">Tunjukkan kode tiket unik Anda kepada petugas saat proses check-in.</p>
    </div>
    <a href="/events" class="btn btn-outline-primary btn-sm px-3">
        <i class="bi bi-plus-lg me-1"></i> Pesan Tiket Lagi
    </a>
</div>

<?php if (empty($tickets)): ?>
    <div class="card p-5 text-center text-muted">
        <i class="bi bi-ticket-perforated fs-1 mb-2"></i>
        <div class="mb-3">Anda belum memiliki e-ticket.</div>
        <a href="/events" class="btn btn-primary mx-auto">Jelajahi Acara</a>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($tickets as $t): ?>
        <?php $isValid = $t['status'] === 'Valid'; ?>
        <div class="col">
            <div class="ticket-stub h-100 d-flex flex-column">
                <div class="ticket-stub-top d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="small text-uppercase" style="color:rgba(255,255,255,0.75);letter-spacing:0.06em;">E-Ticket</div>
                        <h5 class="fw-bold mb-0"><?= esc($t['ticket_name'] ?? '-') ?></h5>
                    </div>
                    <span class="badge rounded-pill <?= $isValid ? 'bg-success' : 'bg-secondary' ?>">
                        <?= esc($t['status']) ?>
                    </span>
                </div>

                <div class="p-4 d-flex flex-column flex-grow-1">
                    <div class="fw-bold text-primary mb-2"><?= esc($t['event_name'] ?? '-') ?></div>
                    <div class="small text-muted mb-1">
                        <i class="bi bi-calendar-event me-1"></i> <?= esc($t['event_date'] ?? '-') ?>
                    </div>
                    <div class="small text-muted mb-1">
                        <i class="bi bi-geo-alt me-1"></i> <?= esc($t['venue'] ?? '-') ?>
                    </div>
                    <div class="small text-muted mb-3">
                        <i class="bi bi-person me-1"></i> <?= esc($t['attendee_name'] ?? '-') ?>
                    </div>

                    <div class="ticket-code-box mt-auto">
                        <div class="small text-muted mb-1">Kode Tiket Check-in</div>
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <span class="font-monospace fw-bold text-dark fs-6"><?= esc($t['ticket_code']) ?></span>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary py-1 px-2 btn-copy-code"
                                data-code="<?= esc($t['ticket_code']) ?>"
                                title="Salin kode tiket"
                            >
                                <i class="bi bi-clipboard"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.btn-copy-code').forEach((btn) => {
    btn.addEventListener('click', async () => {
        const code = btn.getAttribute('data-code');
        try {
            await navigator.clipboard.writeText(code);
            btn.innerHTML = '<i class="bi bi-check2 text-success"></i>';
            setTimeout(() => {
                btn.innerHTML = '<i class="bi bi-clipboard"></i>';
            }, 1500);
        } catch (e) {
            btn.innerHTML = '<i class="bi bi-clipboard"></i>';
        }
    });
});
</script>
<?= $this->endSection() ?>

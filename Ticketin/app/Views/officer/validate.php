<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Validasi Kode Tiket</h2>
        <p class="text-muted mb-0">Masukkan kode unik pada e-ticket peserta untuk melakukan check-in.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="/officer/dashboard" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Dashboard</a>
        <a href="/officer/history" class="btn btn-outline-primary"><i class="bi bi-clock-history me-1"></i> Riwayat Check-in</a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="icon-badge bg-primary-subtle text-primary">
                        <i class="bi bi-patch-check fs-4"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">Check-in Peserta</h5>
                        <small class="text-muted">Setiap kode tiket hanya dapat digunakan satu kali.</small>
                    </div>
                </div>

                <label for="ticket-code-input" class="form-label fw-semibold">Kode Tiket</label>
                <div class="input-group input-group-lg mb-2">
                    <span class="input-group-text bg-white"><i class="bi bi-ticket-perforated text-primary"></i></span>
                    <input
                        type="text"
                        id="ticket-code-input"
                        class="form-control font-monospace text-uppercase"
                        placeholder="Contoh: TKT-DEMO-SEM-001"
                        autocomplete="off"
                        autofocus
                    >
                </div>
                <div class="form-text mb-4">
                    Minta peserta menunjukkan e-ticket lalu masukkan kode yang tertera. Tekan <kbd>Enter</kbd> atau klik tombol validasi.
                </div>

                <button id="btn-validate" type="button" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-check2-circle me-2"></i>Validasi &amp; Check-in
                </button>

                <div id="result" class="mt-4"></div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const resultDiv   = document.getElementById('result');
const btnValidate = document.getElementById('btn-validate');
const codeInput   = document.getElementById('ticket-code-input');

function csrfHeaders(extra = {}) {
    return Object.assign({
        [document.querySelector('meta[name="csrf-header"]').content]: document.querySelector('meta[name="csrf-token"]').content
    }, extra);
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
}

async function validateTicket(code) {
    const trimmed = code.trim().toUpperCase();
    if (!trimmed) {
        resultDiv.innerHTML = '<div class="alert alert-warning d-flex align-items-center gap-2 mb-0"><i class="bi bi-exclamation-triangle-fill"></i><span>Masukkan kode tiket terlebih dahulu.</span></div>';
        codeInput.focus();
        return;
    }

    btnValidate.disabled = true;
    btnValidate.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memverifikasi...';

    try {
        const res = await fetch('/officer/verify', {
            method: 'POST',
            headers: csrfHeaders({'Content-Type': 'application/x-www-form-urlencoded'}),
            body: new URLSearchParams({ticket_code: trimmed})
        });
        const data = await res.json();

        if (data.status === 'success') {
            resultDiv.innerHTML = `
                <div class="alert alert-success border-0 shadow-sm mb-0">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-check-circle-fill fs-3 text-success"></i>
                        <div>
                            <h6 class="fw-bold mb-1">${escapeHtml(data.message)}</h6>
                            <div class="small">Kode Tiket: <strong class="font-monospace">${escapeHtml(data.ticket_code)}</strong></div>
                            <div class="small">Peserta: <strong>${escapeHtml(data.attendee || '-')}</strong></div>
                        </div>
                    </div>
                </div>`;
            codeInput.value = '';
        } else if (data.status === 'rejected') {
            resultDiv.innerHTML = `
                <div class="alert alert-danger border-0 shadow-sm mb-0">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-x-circle-fill fs-3 text-danger"></i>
                        <div>
                            <h6 class="fw-bold mb-1">${escapeHtml(data.message)}</h6>
                            <div class="small">Kode Tiket: <strong class="font-monospace">${escapeHtml(data.ticket_code)}</strong></div>
                        </div>
                    </div>
                </div>`;
        } else {
            resultDiv.innerHTML = `
                <div class="alert alert-warning border-0 shadow-sm mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>${escapeHtml(data.message)}</span>
                </div>`;
        }
    } catch (e) {
        resultDiv.innerHTML = '<div class="alert alert-danger mb-0"><i class="bi bi-wifi-off me-2"></i>Terjadi kesalahan jaringan. Silakan coba lagi.</div>';
    }

    btnValidate.disabled = false;
    btnValidate.innerHTML = '<i class="bi bi-check2-circle me-2"></i>Validasi &amp; Check-in';
    codeInput.focus();
}

btnValidate.addEventListener('click', () => validateTicket(codeInput.value));
codeInput.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
        e.preventDefault();
        validateTicket(codeInput.value);
    }
});
</script>
<?= $this->endSection() ?>

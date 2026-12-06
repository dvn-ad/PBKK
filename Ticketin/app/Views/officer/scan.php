<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Validasi Tiket</h2>
    <a href="/officer/history" class="btn btn-outline-primary"><i class="bi bi-clock-history"></i> Riwayat Check-in</a>
</div>
<div class="card">
    <div class="card-body">
        <h5 class="card-title">Pindai QR Code Tiket</h5>
        <p class="text-muted">Arahkan kamera pada QR code e-tiket peserta. Jika kamera tidak tersedia, masukkan token secara manual.</p>

        <div id="qr-reader" class="w-100 rounded border mb-3" style="min-height:280px;background:#0f172a;overflow:hidden;display:flex;align-items:center;justify-content:center;"></div>
        <div id="camera-status" class="small text-muted mb-2">Menyiapkan kamera...</div>

        <div class="mt-3">
            <label class="form-label">Atau masukkan QR token secara manual:</label>
            <input type="text" id="qr-token-input" class="form-control" placeholder="Masukkan token QR...">
        </div>
        <button id="btn-validate" class="btn btn-primary mt-3">Validasi</button>
        <div id="result" class="mt-3"></div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
const resultDiv  = document.getElementById('result');
const btnValidate = document.getElementById('btn-validate');
const tokenInput  = document.getElementById('qr-token-input');
const cameraStatus = document.getElementById('camera-status');
const reader = document.getElementById('qr-reader');
const readerPlaceholder = document.createElement('div');
readerPlaceholder.innerHTML = '<div style="color:#64748b;font-size:.9rem;text-align:center;"><i class="bi bi-camera-video" style="font-size:2rem;display:block;margin-bottom:.5rem;"></i>Area kamera pemindai QR</div>';
reader.appendChild(readerPlaceholder);

function csrfHeaders(extra = {}) {
    return Object.assign({
        [document.querySelector('meta[name="csrf-header"]').content]: document.querySelector('meta[name="csrf-token"]').content
    }, extra);
}

async function validateToken(token) {
    if (!token) {
        resultDiv.innerHTML = '<div class="alert alert-warning">Masukkan token QR terlebih dahulu.</div>';
        return;
    }
    btnValidate.disabled = true;
    btnValidate.textContent = 'Memproses...';
    try {
        const res = await fetch('/officer/verify', {
            method: 'POST',
            headers: csrfHeaders({'Content-Type': 'application/x-www-form-urlencoded'}),
            body: new URLSearchParams({qr_token: token})
        });
        const data = await res.json();
        if (data.status === 'success') {
            resultDiv.innerHTML = `<div class="alert alert-success"><strong>✅ ${data.message}</strong><br>Tiket: ${data.ticket_code}<br>Peserta: ${data.attendee ?? '-'}</div>`;
            tokenInput.value = '';
        } else if (data.status === 'rejected') {
            resultDiv.innerHTML = `<div class="alert alert-danger"><strong>⛔ ${data.message}</strong><br>Tiket: ${data.ticket_code}</div>`;
        } else {
            resultDiv.innerHTML = `<div class="alert alert-warning">⚠️ ${data.message}</div>`;
        }
    } catch (e) {
        resultDiv.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan jaringan.</div>';
    }
    btnValidate.disabled = false;
    btnValidate.textContent = 'Validasi';
}

btnValidate.addEventListener('click', () => validateToken(tokenInput.value.trim()));

// Integrasi kamera QR scanner (fallback ke input manual bila kamera gagal).
let scanner = null;
async function startScanner() {
    if (typeof Html5Qrcode === 'undefined') {
        cameraStatus.textContent = 'Library scanner tidak tersedia. Gunakan input manual.';
        return;
    }
    try {
        scanner = new Html5Qrcode('qr-reader');
        await scanner.start(
            { facingMode: 'environment' },
            { fps: 10, qrbox: { width: 240, height: 240 } },
            (decodedText) => {
                tokenInput.value = decodedText;
                validateToken(decodedText);
            },
            () => {}
        );
        cameraStatus.textContent = 'Kamera aktif — arahkan ke QR code tiket.';
    } catch (e) {
        cameraStatus.textContent = 'Kamera tidak dapat diakses. Gunakan input token manual di bawah.';
    }
}
startScanner();

// Jika izin kamera tidak kunjung diberikan (mis. mode demo/headless),
// tampilkan petunjuk fallback agar petugas tetap bisa memakai input manual.
setTimeout(() => {
    if (cameraStatus.textContent === 'Menyiapkan kamera...') {
        cameraStatus.textContent = 'Kamera tidak tersedia pada mode ini. Gunakan input token manual di bawah.';
        if (reader && !reader.querySelector('video')) {
            reader.innerHTML = '<div style="color:#94a3b8;text-align:center;font-size:.9rem;"><i class="bi bi-camera-video-off" style="font-size:2.5rem;display:block;margin-bottom:.5rem;"></i>Kamera tidak aktif</div>';
        }
    }
}, 2500);
</script>
<?= $this->endSection() ?>

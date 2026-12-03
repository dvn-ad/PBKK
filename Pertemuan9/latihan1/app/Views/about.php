<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="section-title h3 mb-1">Tentang Aplikasi</h1>
        <p class="section-sub mb-0">Bagaimana CodeIgniter 4 memproses sebuah permintaan web.</p>
    </div>
    <span class="badge text-bg-light border">Latihan 2-2 &amp; 2-3</span>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card-soft p-4 h-100">
            <div class="stat-icon">&#128451;</div>
            <h2 class="h6 fw-bold">Model</h2>
            <p class="small text-muted mb-0">Bertanggung jawab atas data dan database. Semua query, validasi data, dan relasi tabel diletakkan di lapisan ini.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-soft p-4 h-100">
            <div class="stat-icon">&#127912;</div>
            <h2 class="h6 fw-bold">View</h2>
            <p class="small text-muted mb-0">Bertanggung jawab atas tampilan. View hanya menerima data dari controller dan merendernya menjadi HTML.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-soft p-4 h-100">
            <div class="stat-icon">&#9881;</div>
            <h2 class="h6 fw-bold">Controller</h2>
            <p class="small text-muted mb-0">Menerima request, memanggil model, lalu mengirim hasilnya ke view. Controller adalah penghubung antara Model dan View.</p>
        </div>
    </div>
</div>

<div class="card-soft p-4">
    <h2 class="h6 fw-bold mb-3">Alur Request di CodeIgniter 4</h2>
    <div class="d-flex flex-wrap align-items-center gap-2 small">
        <span class="badge text-bg-dark p-2">Browser</span>
        <span class="text-muted">&rarr;</span>
        <span class="badge text-bg-primary p-2">public/index.php</span>
        <span class="text-muted">&rarr;</span>
        <span class="badge text-bg-primary p-2">Router (app/Config/Routes.php)</span>
        <span class="text-muted">&rarr;</span>
        <span class="badge text-bg-success p-2">Controller</span>
        <span class="text-muted">&rarr;</span>
        <span class="badge text-bg-warning p-2">Model &harr; MySQL</span>
        <span class="text-muted">&rarr;</span>
        <span class="badge text-bg-info p-2">View</span>
        <span class="text-muted">&rarr;</span>
        <span class="badge text-bg-dark p-2">HTML Response</span>
    </div>
    <hr>
    <p class="small text-muted mb-0">Sebagai contoh, ketika pengguna membuka <code>/mahasiswa</code>, router memanggil <code>Mahasiswa::index()</code>. Controller meminta <code>MahasiswaModel</code> mengambil data, kemudian mengirimnya ke <code>app/Views/mahasiswa/index.php</code> untuk ditampilkan.</p>
</div>
<?= $this->endSection() ?>

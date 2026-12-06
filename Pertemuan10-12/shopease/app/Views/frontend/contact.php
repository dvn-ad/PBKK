<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h3>Kontak Kami</h3>
<div class="row">
    <div class="col-md-6">
        <p>Hubungi kami untuk informasi lebih lanjut tentang produk dan layanan ShopEase.</p>
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><i class="bi bi-envelope"></i> support@shopease.id</li>
            <li class="list-group-item"><i class="bi bi-telephone"></i> 0800-123-4567</li>
            <li class="list-group-item"><i class="bi bi-geo-alt"></i> Jakarta, Indonesia</li>
        </ul>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Kirim Pesan</h5>
                <form>
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pesan</label>
                        <textarea class="form-control" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-primary">Pembayaran</h3>
                    <p class="text-muted">Booking: <strong><?= esc($booking['booking_code'] ?? '-') ?></strong></p>
                </div>

                <div class="mb-3">
                    <label class="form-label">Total Pembayaran</label>
                    <input type="text" class="form-control" value="Rp<?= number_format($booking['total_amount'] ?? 0, 0, ',', '.') ?>" readonly>
                </div>

                <form action="/customer/payment" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="booking_code" value="<?= esc($booking['booking_code'] ?? '') ?>">
                    <input type="hidden" name="amount" value="<?= esc($booking['total_amount'] ?? 0) ?>">

                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="va">Virtual Account</option>
                            <option value="qris">QRIS</option>
                            <option value="ewallet">E-Wallet</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="manual">Konfirmasi Manual</option>
                        </select>
                        <div class="form-text">Pilih metode pembayaran. Pembayaran akan diverifikasi oleh admin.</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Ajukan Pembayaran</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

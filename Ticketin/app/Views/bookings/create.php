<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-primary">Pesan Tiket</h3>
                    <p class="text-muted"><?= esc($event['event_name']) ?></p>
                </div>

                <form action="/customer/bookings" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="event_id" value="<?= esc($event['id']) ?>">
                    <input type="hidden" name="attendee_name" value="<?= session()->get('name') ?>">
                    <input type="hidden" name="attendee_email" value="<?= session()->get('email') ?>">

                    <div class="mb-3">
                        <label class="form-label">Kategori Tiket</label>
                        <select name="ticket_category_id" class="form-select" required onchange="updateTotal()">
                            <?php foreach ($tickets as $tc): ?>
                                <option value="<?= $tc['id'] ?>" data-price="<?= $tc['price'] ?>"
                                    data-available="<?= max(0, $tc['quota'] - $tc['reserved_qty'] - $tc['sold_qty']) ?>">
                                    <?= esc($tc['ticket_name']) ?> - Rp<?= number_format($tc['price'], 0, ',', '.') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text" id="availableInfo"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah Tiket</label>
                        <input type="number" name="quantity" class="form-control" min="1" value="1" required onchange="updateTotal()">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Peserta</label>
                        <input type="text" name="attendee_name" class="form-control" placeholder="Nama lengkap peserta" required value="<?= esc(session()->get('name')) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Peserta</label>
                        <input type="email" name="attendee_email" class="form-control" placeholder="email@contoh.com" required value="<?= esc(session()->get('email')) ?>">
                    </div>

                    <div class="card mb-3 bg-light">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Subtotal</span>
                                <span id="subtotalDisplay" class="fw-bold">Rp0</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Biaya Admin</span>
                                <span class="fw-bold">Rp5.000</span>
                            </div>
                            <div class="d-flex justify-content-between border-top pt-2">
                                <span class="fw-bold">Total Pembayaran</span>
                                <span id="totalDisplay" class="fw-bold text-primary">Rp0</span>
                            </div>
                            <input type="hidden" name="total_amount" id="totalAmount">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Lanjutkan ke Pembayaran</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updateTotal() {
    const select = document.querySelector('select[name="ticket_category_id"]');
    const qty = parseInt(document.querySelector('input[name="quantity"]').value) || 1;
    const opt = select.options[select.selectedIndex];
    const price = parseFloat(opt.getAttribute('data-price'));
    const available = parseInt(opt.getAttribute('data-available'));
    document.getElementById('availableInfo').textContent = 'Sisa stok: ' + available;
    if (qty > available) {
        document.getElementById('availableInfo').className = 'text-danger';
    } else {
        document.getElementById('availableInfo').className = 'text-muted';
    }
    const subtotal = price * qty;
    const adminFee = 5000;
    const total = subtotal + adminFee;
    document.getElementById('subtotalDisplay').textContent = 'Rp' + subtotal.toLocaleString('id-ID');
    document.getElementById('totalDisplay').textContent = 'Rp' + total.toLocaleString('id-ID');
    document.getElementById('totalAmount').value = total;
}
updateTotal();
</script>
<?= $this->endSection() ?>

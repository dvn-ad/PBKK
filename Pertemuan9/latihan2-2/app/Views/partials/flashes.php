<?php
$pesanError   = session()->getFlashdata('error');
$pesanSukses  = session()->getFlashdata('success');
$errorValidasi = session()->getFlashdata('errors');
?>
<?php if ($pesanSukses): ?>
    <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
        <?= esc($pesanSukses) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<?php if ($pesanError): ?>
    <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
        <?= esc($pesanError) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<?php if (is_array($errorValidasi) && $errorValidasi !== []): ?>
    <div class="alert alert-danger py-2" role="alert">
        <div class="fw-semibold small mb-1">Periksa kembali isian berikut:</div>
        <ul class="mb-0 small">
            <?php foreach ($errorValidasi as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

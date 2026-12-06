<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ShopEase Admin') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar { min-width: 220px; height: 100vh; position: fixed; top: 0; left: 0; }
        .main-content { margin-left: 220px; padding: 20px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/admin/dashboard">🛍️ ShopEase Admin</a>
            <a href="/admin/logout" class="btn btn-sm btn-danger">Logout</a>
        </div>
    </nav>

    <div class="row">
        <div class="col-2 sidebar bg-light border-end">
            <ul class="nav flex-column p-3">
                <li class="nav-item"><a class="nav-link <?= uri_string() == 'admin/dashboard' ? 'active' : '' ?>" href="/admin/dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with(uri_string(), 'admin/products') ? 'active' : '' ?>" href="/admin/products"><i class="bi bi-box"></i> Produk</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with(uri_string(), 'admin/categories') ? 'active' : '' ?>" href="/admin/categories"><i class="bi bi-tags"></i> Kategori</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with(uri_string(), 'admin/orders') ? 'active' : '' ?>" href="/admin/orders"><i class="bi bi-cart"></i> Pesanan</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with(uri_string(), 'admin/payments') ? 'active' : '' ?>" href="/admin/payments/verify"><i class="bi bi-currency-exchange"></i> Verifikasi Pembayaran</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with(uri_string(), 'admin/shipments') ? 'active' : '' ?>" href="/admin/shipments"><i class="bi bi-truck"></i> Pengiriman</a></li>
            </ul>
        </div>
        <div class="col-10 main-content">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible"><?= session()->getFlashdata('success') ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible"><?= session()->getFlashdata('error') ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <h2><?= $title ?? 'Admin' ?></h2>
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

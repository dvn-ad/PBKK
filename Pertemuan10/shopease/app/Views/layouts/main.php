<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .navbar-brand { font-weight: 700; font-size: 1.5rem; }
        .product-card { transition: transform 0.2s; border: none; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .product-img { height: 200px; object-fit: cover; border-radius: 0.5rem 0.5rem 0 0; }
        .badge-pill { font-size: 0.75rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">🛍️ ShopEase</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link <?= uri_string() === '' ? 'active' : '' ?>" href="/">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="/katalog">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="/about">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contact">Kontak</a></li>
                </ul>
                <ul class="navbar-nav">
                    <?php if (session()->get('isLoggedIn')): ?>
                        <?php if (session()->get('user_role') === 'admin' || session()->get('user_role') === 'operator'): ?>
                            <li class="nav-item"><a class="nav-link" href="/admin/dashboard">Admin</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="/cart">
                            Keranjang <span class="badge bg-warning text-dark">
                                <?= isset($cartCount) ? $cartCount : 0 ?>
                            </span>
                        </a></li>
                        <li class="nav-item"><a class="nav-link" href="/orders">Pesanan Saya</a></li>
                        <li class="nav-item"><a class="nav-link text-danger" href="/logout">Logout</a></li>
                        <li class="nav-item"><span class="nav-link text-muted">Halo, <?= esc(session()->get('user_name')) ?></span></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="/register">Daftar</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <main class="container my-4">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>ShopEase Online Store</h5>
                    <p>Aplikasi toko online berbasis CodeIgniter 4 untuk praktikum Web Framework.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">&copy; 2026 ShopEase. Dibangun dengan CodeIgniter 4.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

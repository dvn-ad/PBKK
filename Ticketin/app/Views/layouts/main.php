<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'TIKETIN') ?></title>
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #123B72;
            --secondary: #2563EB;
            --accent: #F59E0B;
            --bg: #F1F5F9;
        }
        body { background: var(--bg); font-family: 'Inter', 'Poppins', system-ui, -apple-system, sans-serif; }
        .navbar { background: var(--primary) !important; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .navbar-brand { font-weight: 700; font-size: 1.25rem; letter-spacing: -0.5px; }
        .nav-link { color: rgba(255,255,255,0.9) !important; font-weight: 500; }
        .nav-link:hover, .nav-link.active { color: #fff !important; }
        .btn-primary { background: var(--primary); border: none; }
        .btn-primary:hover { background: #0e305c; }
        .text-primary { color: var(--primary) !important; }
        .bg-primary { background-color: var(--primary) !important; }
        .btn-outline-primary { color: var(--primary); border-color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); color: #fff; }
        a { color: var(--secondary); }
        a:hover { color: var(--primary); }
        .btn-accent { background: var(--accent); color: #000; border: none; }
        .btn-accent:hover { background: #d97706; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .stat-card { background: #fff; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .stat-number { font-size: 2rem; font-weight: 700; color: var(--primary); }
        .stat-label { color: #64748b; font-size: 0.9rem; }
        .table { background: #fff; border-radius: 8px; overflow: hidden; }
        .table thead { background: #f8fafc; color: #475569; }
        .badge { font-weight: 600; }
        .alert { border-radius: 8px; }
        .footer { margin-top: auto; padding: 1.5rem 0; color: #64748b; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="/">TIKETIN</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link <?= uri_string() === '/' ? 'active' : '' ?>" href="/"><i class="bi bi-house-door"></i> Beranda</a></li>
                <li class="nav-item"><a class="nav-link <?= uri_string() === 'events' ? 'active' : '' ?>" href="/events"><i class="bi bi-calendar-event"></i> Acara</a></li>
            </ul>
            <ul class="navbar-nav">
                <?php if (session()->get('isLoggedIn')): ?>
                    <?php $role = session()->get('role_name'); ?>
                    <?php if ($role === 'Super Admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="/admin/dashboard"><i class="bi bi-speedometer2"></i> Admin</a></li>
                    <?php elseif ($role === 'Event Organizer'): ?>
                        <li class="nav-item"><a class="nav-link" href="/organizer/dashboard"><i class="bi bi-speedometer2"></i> Organizer</a></li>
                    <?php elseif ($role === 'Ticket Officer'): ?>
                        <li class="nav-item"><a class="nav-link" href="/officer/dashboard"><i class="bi bi-battery-charging"></i> Petugas</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="/customer/dashboard"><i class="bi bi-ticket"></i> Tiket Saya</a></li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <form action="/logout" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="nav-link btn btn-link border-0"><i class="bi bi-box-arrow-right"></i> Logout</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/login"><i class="bi bi-box-arrow-in-right"></i> Masuk</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-light text-dark ms-2" href="/register"><i class="bi bi-person-plus"></i> Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (isset($errors) && is_array($errors)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">
                <?php foreach ($errors as $field => $msg): ?>
                    <li><?= esc($msg) ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="footer text-center">
    <div class="container">
        &copy; 2026 <strong>TIKETIN</strong> - Online Ticket Booking & Management System. Built with CodeIgniter 4.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>

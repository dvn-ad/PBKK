<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'TIKETIN') ?></title>
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0F2D59;
            --primary-light: #1D4ED8;
            --secondary: #2563EB;
            --accent: #F59E0B;
            --surface: #FFFFFF;
            --bg: #F4F6FB;
            --text-main: #0F172A;
            --text-muted: #64748B;
            --border: #E2E8F0;
            --radius: 16px;
            --shadow-sm: 0 2px 10px rgba(15, 23, 42, 0.05);
            --shadow-md: 0 10px 28px rgba(15, 45, 89, 0.09);
        }

        html, body {
            height: 100%;
        }

        body {
            background: var(--bg);
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1 0 auto;
        }

        /* Navbar */
        .navbar-tiketin {
            background: rgba(15, 45, 89, 0.96);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.12);
            padding: 0.75rem 0;
        }

        .navbar-tiketin .navbar-brand {
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: -0.02em;
            color: #fff !important;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563EB 0%, #38BDF8 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        }

        .navbar-tiketin .nav-link {
            color: rgba(255, 255, 255, 0.84) !important;
            font-weight: 500;
            padding: 0.5rem 0.9rem !important;
            border-radius: 10px;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .navbar-tiketin .nav-link:hover,
        .navbar-tiketin .nav-link.active {
            color: #fff !important;
            background: rgba(255, 255, 255, 0.12);
        }

        .navbar-tiketin .btn-nav-register {
            background: var(--accent);
            color: #0F172A !important;
            font-weight: 700;
            border-radius: 10px;
            padding: 0.5rem 1.05rem !important;
            transition: transform 0.15s ease, background-color 0.2s ease;
        }

        .navbar-tiketin .btn-nav-register:hover {
            background: #FBBF24;
            transform: translateY(-1px);
        }

        /* Buttons */
        .btn {
            border-radius: 10px;
            font-weight: 600;
            transition: transform 0.15s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border: none;
            box-shadow: 0 4px 12px rgba(15, 45, 89, 0.18);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #0B2347 0%, #1E40AF 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(15, 45, 89, 0.25);
        }

        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .btn-accent {
            background: var(--accent);
            color: #0F172A;
            border: none;
        }

        .btn-accent:hover {
            background: #D97706;
            color: #fff;
        }

        .text-primary { color: var(--primary) !important; }
        .bg-primary { background-color: var(--primary) !important; }
        a { color: var(--secondary); text-decoration: none; }
        a:hover { color: var(--primary); }

        /* Cards & Stats */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }

        .event-card {
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .event-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
            border-color: rgba(37, 99, 235, 0.28);
        }

        .event-poster {
            height: 205px;
            object-fit: cover;
            transition: transform 0.35s ease;
        }

        .event-card:hover .event-poster {
            transform: scale(1.03);
        }

        .poster-wrap {
            overflow: hidden;
            position: relative;
            background: #E2E8F0;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.4rem 1.5rem;
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .stat-number {
            font-size: clamp(1.35rem, 2.5vw, 1.9rem);
            font-weight: 800;
            color: var(--primary);
            line-height: 1.1;
            overflow-wrap: anywhere;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .icon-badge {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Hero */
        .hero-banner {
            background: linear-gradient(135deg, #0F2D59 0%, #1E3A8A 55%, #2563EB 100%);
            color: #fff;
            border-radius: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(15, 45, 89, 0.22);
        }

        .hero-banner::after {
            content: '';
            position: absolute;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.28) 0%, rgba(245, 158, 11, 0) 70%);
            right: -80px;
            top: -100px;
            pointer-events: none;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #fff;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .feature-chip {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            box-shadow: var(--shadow-sm);
        }

        /* Ticket stub */
        .ticket-stub {
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid var(--border);
            background: #fff;
            box-shadow: var(--shadow-sm);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .ticket-stub:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .ticket-stub-top {
            background: linear-gradient(135deg, var(--primary) 0%, #1D4ED8 100%);
            color: #fff;
            padding: 1rem 1.25rem;
        }

        .ticket-code-box {
            background: #F8FAFC;
            border: 1.5px dashed #94A3B8;
            border-radius: 12px;
            padding: 0.75rem 1rem;
        }

        /* Forms & Tables */
        .form-control, .form-select {
            border-radius: 10px;
            border-color: #CBD5E1;
            padding: 0.65rem 0.9rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.14);
        }

        .table {
            background: #fff;
            margin-bottom: 0;
        }

        .table thead th {
            background: #F8FAFC;
            color: #475569;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--border);
            padding: 0.85rem 1rem;
        }

        .table tbody td {
            padding: 0.9rem 1rem;
            vertical-align: middle;
        }

        .badge {
            font-weight: 600;
            letter-spacing: 0.01em;
        }

        .alert {
            border-radius: 12px;
        }

        .footer {
            flex-shrink: 0;
            background: #fff;
            border-top: 1px solid var(--border);
            padding: 1.5rem 0;
            color: var(--text-muted);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-tiketin sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/">
            <span class="brand-mark"><i class="bi bi-ticket-perforated-fill"></i></span>
            <span>TIKETIN</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto ms-lg-3 gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() === '' || uri_string() === '/' ? 'active' : '' ?>" href="/">
                        <i class="bi bi-house-door me-1"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with(uri_string(), 'events') ? 'active' : '' ?>" href="/events">
                        <i class="bi bi-calendar-event me-1"></i> Acara
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav align-items-lg-center gap-1">
                <?php if (session()->get('isLoggedIn')): ?>
                    <?php $role = session()->get('role_name'); ?>
                    <?php if ($role === 'Super Admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="/admin/dashboard"><i class="bi bi-speedometer2 me-1"></i> Dashboard Admin</a></li>
                    <?php elseif ($role === 'Event Organizer'): ?>
                        <li class="nav-item"><a class="nav-link" href="/organizer/dashboard"><i class="bi bi-speedometer2 me-1"></i> Dashboard Organizer</a></li>
                    <?php elseif ($role === 'Ticket Officer'): ?>
                        <li class="nav-item"><a class="nav-link" href="/officer/dashboard"><i class="bi bi-patch-check me-1"></i> Panel Petugas</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="/customer/dashboard"><i class="bi bi-grid me-1"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="/customer/tickets"><i class="bi bi-ticket-perforated me-1"></i> Tiket Saya</a></li>
                    <?php endif; ?>
                    <li class="nav-item ms-lg-1">
                        <form action="/logout" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="nav-link btn btn-link border-0 w-100 text-start">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/login"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</a></li>
                    <li class="nav-item ms-lg-1"><a class="nav-link btn-nav-register" href="/register"><i class="bi bi-person-plus me-1"></i> Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4 py-md-5">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill"></i>
            <div><?= esc(session()->getFlashdata('success')) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-octagon-fill"></i>
            <div><?= esc(session()->getFlashdata('error')) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php $validationErrors = $errors ?? session()->getFlashdata('errors'); ?>
    <?php if (!empty($validationErrors) && is_array($validationErrors)): ?>
        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show">
            <ul class="mb-0">
                <?php foreach ($validationErrors as $field => $msg): ?>
                    <li><?= esc($msg) ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div>
            <strong class="text-primary">TIKETIN</strong> &mdash; Online Ticket Booking &amp; Management System
        </div>
        <div class="small">&copy; 2026 TIKETIN · Built with CodeIgniter 4 &amp; Bootstrap 5</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>

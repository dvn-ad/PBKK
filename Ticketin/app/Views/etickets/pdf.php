<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>E-Ticket <?= esc($ticket['ticket_code']) ?></title>
    <style>
        @page { size: A4; margin: 1.4cm; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; color: #0f172a; }
        .ticket { border: 2px solid #0f2d59; border-radius: 14px; overflow: hidden; background: #ffffff; }
        .ticket-header { background: #0f2d59; color: #ffffff; padding: 20px 26px; }
        .brand { font-size: 24px; font-weight: 700; letter-spacing: 1px; }
        .brand-sub { font-size: 11px; color: #cbd5e1; margin-top: 2px; }
        .status-pill { float: right; margin-top: -32px; background: <?= ($ticket['status'] ?? '') === 'Valid' ? '#16a34a' : '#64748b' ?>; color: #ffffff; padding: 5px 14px; border-radius: 999px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .ticket-body { padding: 24px 26px; }
        .left { float: left; width: 60%; }
        .right { float: right; width: 35%; }
        .clear { clear: both; }
        .field { margin-bottom: 12px; }
        .field .label { display: block; font-size: 9px; text-transform: uppercase; letter-spacing: 0.6px; color: #64748b; margin-bottom: 2px; }
        .field .value { display: block; font-size: 13px; font-weight: 600; color: #0f172a; }
        .code-panel { border: 2px dashed #0f2d59; background: #f8fafc; border-radius: 10px; padding: 18px 14px; text-align: center; }
        .code-panel-label { font-size: 9px; text-transform: uppercase; letter-spacing: 0.8px; color: #64748b; margin-bottom: 8px; }
        .code-value { font-family: monospace; font-size: 14px; font-weight: 700; color: #0f2d59; word-break: break-all; }
        .code-note { font-size: 10px; color: #475569; margin-top: 10px; line-height: 1.4; }
        .footer-note { font-size: 10px; color: #64748b; border-top: 1px solid #e2e8f0; padding: 14px 26px; background: #f8fafc; }
    </style>
</head>
<body>
<div class="ticket">
    <div class="ticket-header">
        <div class="brand">TIKETIN</div>
        <div class="brand-sub">Online Ticket Booking &amp; Management System</div>
        <div class="status-pill"><?= esc($ticket['status']) ?></div>
        <div class="clear"></div>
    </div>

    <div class="ticket-body">
        <div class="left">
            <div class="field">
                <span class="label">Acara</span>
                <span class="value" style="font-size:15px;color:#0f2d59;"><?= esc($ticket['event_name'] ?? '-') ?></span>
            </div>
            <div class="field">
                <span class="label">Nama Peserta</span>
                <span class="value"><?= esc($ticket['attendee_name'] ?? '-') ?></span>
            </div>
            <div class="field">
                <span class="label">Kategori Tiket</span>
                <span class="value"><?= esc($ticket['ticket_name'] ?? '-') ?></span>
            </div>
            <div class="field">
                <span class="label">Tanggal &amp; Waktu</span>
                <span class="value"><?= esc($ticket['event_date'] ?? '-') ?> &middot; <?= esc(substr((string) ($ticket['start_time'] ?? ''), 0, 5)) ?> - <?= esc(substr((string) ($ticket['end_time'] ?? ''), 0, 5)) ?></span>
            </div>
            <div class="field">
                <span class="label">Lokasi</span>
                <span class="value"><?= esc($ticket['venue'] ?? '-') ?>, <?= esc($ticket['address'] ?? '-') ?></span>
            </div>
            <div class="field">
                <span class="label">Nomor Booking</span>
                <span class="value" style="font-family:monospace;"><?= esc($ticket['booking_code'] ?? '-') ?></span>
            </div>
        </div>
        <div class="right">
            <div class="code-panel">
                <div class="code-panel-label">Kode Tiket Check-in</div>
                <div class="code-value"><?= esc($ticket['ticket_code']) ?></div>
                <div class="code-note">Tunjukkan kode tiket ini kepada petugas di pintu masuk untuk proses check-in.</div>
            </div>
        </div>
        <div class="clear"></div>
    </div>

    <div class="footer-note">
        Tiket ini diterbitkan secara elektronik oleh TIKETIN. Setiap kode tiket bersifat unik dan hanya berlaku untuk satu kali check-in.
    </div>
</div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>E-Ticket <?= esc($ticket['ticket_code']) ?></title>
    <style>
        @page { size: A4; margin: 1.2cm; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; color: #1e293b; }
        .ticket { border: 2px solid #123B72; border-radius: 14px; padding: 26px 30px; background: #ffffff; }
        .ticket-header { border-bottom: 4px solid #123B72; padding-bottom: 12px; margin-bottom: 18px; }
        .brand { font-size: 26px; font-weight: 700; color: #123B72; letter-spacing: 1px; }
        .brand-sub { font-size: 11px; color: #64748b; margin-top: 2px; }
        .ticket-code { float: right; font-size: 11px; background: #f1f5f9; padding: 6px 10px; border-radius: 4px; font-family: monospace; color: #334155; }
        .clear { clear: both; }
        .ticket-body { margin-bottom: 18px; }
        .left { float: left; width: 62%; }
        .right { float: right; width: 34%; text-align: center; }
        .field { margin-bottom: 9px; }
        .field .label { display: block; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; }
        .field .value { display: block; font-size: 13px; font-weight: 600; color: #0f172a; }
        .qr-box { border: 2px dashed #123B72; border-radius: 10px; padding: 10px; }
        .qr-label { font-size: 10px; color: #64748b; margin-top: 6px; }
        .status { display: inline-block; margin-top: 8px; padding: 4px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; color: #ffffff; background: #16a34a; }
        .footer-note { font-size: 10px; color: #94a3b8; margin-top: 18px; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
<div class="ticket">
    <div class="ticket-header">
        <div class="brand">TIKETIN</div>
        <div class="brand-sub">Online Ticket Booking &amp; Management System</div>
        <div class="ticket-code">Kode: <?= esc($ticket['ticket_code']) ?></div>
        <div class="clear"></div>
    </div>

    <div class="ticket-body">
        <div class="left">
            <div class="field"><span class="label">Nama Peserta</span><span class="value"><?= esc($ticket['attendee_name'] ?? '-') ?></span></div>
            <div class="field"><span class="label">Nomor Booking</span><span class="value"><?= esc($ticket['booking_code'] ?? '-') ?></span></div>
            <div class="field"><span class="label">Acara</span><span class="value"><?= esc($ticket['event_name'] ?? '-') ?></span></div>
            <div class="field"><span class="label">Tanggal &amp; Waktu</span><span class="value"><?= esc($ticket['event_date'] ?? '-') ?> &middot; <?= esc(substr((string) ($ticket['start_time'] ?? ''), 0, 5)) ?> - <?= esc(substr((string) ($ticket['end_time'] ?? ''), 0, 5)) ?></span></div>
            <div class="field"><span class="label">Lokasi</span><span class="value"><?= esc($ticket['venue'] ?? '-') ?>, <?= esc($ticket['address'] ?? '-') ?></span></div>
            <div class="field"><span class="label">Kategori Tiket</span><span class="value"><?= esc($ticket['ticket_name'] ?? '-') ?></span></div>
            <div class="field"><span class="label">Status</span><span class="status"><?= esc($ticket['status']) ?></span></div>
        </div>
        <div class="right">
            <div class="qr-box">
                <?= $qrHtml ?>
                <div class="qr-label">Scan QR ini saat check-in</div>
            </div>
        </div>
        <div class="clear"></div>
    </div>

    <div class="footer-note">
        Tiket ini dibuat secara elektronik oleh TIKETIN. Setiap tiket memiliki QR token unik dan hanya dapat digunakan untuk satu kali check-in.
    </div>
</div>
</body>
</html>

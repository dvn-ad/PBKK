<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan - TIKETIN</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; margin: 24px; }
        .header { border-bottom: 2px solid #0f2d59; padding-bottom: 10px; margin-bottom: 18px; }
        .header h1 { margin: 0; font-size: 20px; color: #0f2d59; }
        .header p { margin: 4px 0 0; color: #475569; font-size: 11px; }
        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .summary-table td { border: 1px solid #cbd5e1; padding: 10px 12px; width: 50%; background: #f8fafc; }
        .summary-label { font-size: 11px; color: #64748b; }
        .summary-value { font-size: 16px; font-weight: bold; color: #0f2d59; margin-top: 4px; }
        h3 { font-size: 14px; color: #0f2d59; margin: 18px 0 8px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        table.data th, table.data td { border: 1px solid #cbd5e1; padding: 7px 9px; text-align: left; }
        table.data th { background: #0f2d59; color: #ffffff; font-weight: bold; }
        table.data td.num, table.data th.num { text-align: right; }
        .empty { color: #64748b; font-style: italic; }
        .footer { margin-top: 24px; font-size: 10px; color: #64748b; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>TIKETIN — Laporan Penjualan</h1>
        <p>Periode: <?= esc($startDate) ?> s/d <?= esc($endDate) ?></p>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Pendapatan</div>
                <div class="summary-value">Rp<?= number_format((float)($summary['total_revenue'] ?? 0), 0, ',', '.') ?></div>
            </td>
            <td>
                <div class="summary-label">Total Pemesanan</div>
                <div class="summary-value"><?= (int)($summary['total_bookings'] ?? 0) ?></div>
            </td>
        </tr>
    </table>

    <h3>Penjualan per Acara</h3>
    <?php if (empty($perEvent)): ?>
        <p class="empty">Tidak ada data penjualan pada periode ini.</p>
    <?php else: ?>
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 36px;">No</th>
                    <th>Acara</th>
                    <th class="num" style="width: 90px;">Pemesanan</th>
                    <th class="num" style="width: 130px;">Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($perEvent as $i => $e): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($e['event_name']) ?></td>
                    <td class="num"><?= (int)$e['bookings'] ?></td>
                    <td class="num">Rp<?= number_format((float)$e['revenue'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h3>Penjualan per Kategori Tiket</h3>
    <?php if (empty($perCategory)): ?>
        <p class="empty">Tidak ada data kategori tiket pada periode ini.</p>
    <?php else: ?>
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 36px;">No</th>
                    <th>Kategori Tiket</th>
                    <th class="num" style="width: 90px;">Terjual</th>
                    <th class="num" style="width: 130px;">Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($perCategory as $i => $c): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($c['ticket_name']) ?></td>
                    <td class="num"><?= (int)$c['qty'] ?></td>
                    <td class="num">Rp<?= number_format((float)$c['revenue'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="footer">Dicetak pada: <?= date('d/m/Y H:i') ?></div>
</body>
</html>

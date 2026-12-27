<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 28px 16px;
            background: #F4F4F5;
            color: #18181B;
            font-family: 'Inter', -apple-system, sans-serif;
            font-size: 14px;
            line-height: 1.5;
        }
        .sheet {
            max-width: 720px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1px solid #E4E4E7;
            border-radius: 12px;
            padding: 32px;
        }
        .top-actions {
            max-width: 720px;
            margin: 0 auto 14px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid #D4D4D8;
            background: #FFFFFF;
            color: #18181B;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-dark { background: #18181B; border-color: #18181B; color: #FFFFFF; }
        .inv-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            padding-bottom: 20px;
            border-bottom: 1px solid #E4E4E7;
        }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 18px; }
        .mark {
            width: 30px; height: 30px; border-radius: 7px;
            background: #18181B; color: #FFFFFF;
            display: inline-flex; align-items: center; justify-content: center; font-size: 14px;
        }
        .mono { font-family: 'JetBrains Mono', monospace; }
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            padding: 20px 0;
            border-bottom: 1px solid #E4E4E7;
        }
        .lbl { font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; color: #71717A; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th { text-align: left; font-size: 11.5px; text-transform: uppercase; color: #71717A; padding: 10px 12px; border-bottom: 1px solid #E4E4E7; white-space: nowrap; }
        td { padding: 14px 12px; border-bottom: 1px solid #F4F4F5; vertical-align: top; }
        th:first-child, td:first-child { padding-left: 0; }
        th:last-child, td:last-child { padding-right: 0; }
        .right { text-align: right; white-space: nowrap; }
        .total-row { display: flex; justify-content: flex-end; gap: 32px; font-size: 16px; font-weight: 700; padding-top: 8px; }
        .key-box {
            margin-top: 22px;
            padding: 14px 16px;
            background: #F4F4F5;
            border: 1px solid #E4E4E7;
            border-radius: 8px;
        }
        .status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: #F4F4F5;
        }
        .status-ok { background: #DCFCE7; color: #166534; }
        .status-warn { background: #FEF3C7; color: #92400E; }
        .status-danger { background: #FEE2E2; color: #991B1B; }
        @media print {
            body { background: #FFFFFF; padding: 0; }
            .top-actions { display: none; }
            .sheet { border: none; padding: 0; }
        }
    </style>
</head>
<body>

<div class="top-actions">
    <a class="btn" href="<?= site_url('pesanan') ?>">&larr; Kembali ke Pesanan</a>
    <button type="button" class="btn btn-dark" onclick="window.print()">Cetak / Simpan PDF</button>
</div>

<main class="sheet">
    <div class="inv-head">
        <div>
            <div class="brand">
                <span class="mark">N</span>
                <span>NexusAI Token Store</span>
            </div>
            <div style="color:#71717A; font-size:12.5px; margin-top:4px;">uas.ergigibrani.my.id</div>
        </div>
        <div style="text-align:right;">
            <div class="lbl">Invoice</div>
            <div class="mono" style="font-weight:700; font-size:16px;"><?= esc($order['kode_invoice']) ?></div>
            <div style="color:#71717A; font-size:12px;"><?= esc(date('d M Y, H:i', strtotime((string) $order['created_at']))) ?></div>
        </div>
    </div>

    <div class="meta-grid">
        <div>
            <div class="lbl">Ditagihkan Kepada</div>
            <div style="font-weight:600; margin-top:4px;"><?= esc($order['nama_user']) ?></div>
            <div class="mono" style="font-size:12.5px; color:#52525B;"><?= esc($order['email_user']) ?></div>
        </div>
        <div style="text-align:right;">
            <div class="lbl">Status Transaksi</div>
            <div style="margin-top:6px;">
                <?php if ($order['status'] === 'selesai'): ?>
                    <span class="status status-ok">LUNAS / AKTIF</span>
                <?php elseif ($order['status'] === 'pending'): ?>
                    <span class="status status-warn">MENUNGGU VERIFIKASI</span>
                <?php else: ?>
                    <span class="status status-danger">DIBATALKAN</span>
                <?php endif ?>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Paket Token AI</th>
                <th>Kuota</th>
                <th class="right">Qty</th>
                <th class="right">Harga Satuan</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong><?= esc($order['nama_paket']) ?></strong>
                    <div class="mono" style="font-size:12px; color:#71717A;"><?= esc($order['provider']) ?> &middot; <?= esc($order['kode_token']) ?></div>
                </td>
                <td class="mono"><?= esc($order['kuota_token']) ?></td>
                <td class="mono right"><?= esc($order['jumlah']) ?>x</td>
                <td class="mono right">Rp <?= number_format($order['harga_satuan'], 0, ',', '.') ?></td>
                <td class="mono right"><strong>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></strong></td>
            </tr>
        </tbody>
    </table>

    <div class="total-row">
        <span>Total Pembayaran</span>
        <span class="mono">Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></span>
    </div>

    <?php if (! empty($order['catatan'])): ?>
        <div style="margin-top:16px; font-size:13px; color:#52525B;">
            <strong>Catatan:</strong> <?= esc($order['catatan']) ?>
        </div>
    <?php endif ?>

    <?php if ($order['status'] === 'selesai' && ! empty($order['api_key_voucher'])): ?>
        <div class="key-box">
            <div class="lbl">API Key Voucher Aktif</div>
            <div class="mono" style="font-size:14px; font-weight:700; margin-top:4px; word-break:break-all;"><?= esc($order['api_key_voucher']) ?></div>
        </div>
    <?php endif ?>
</main>

</body>
</html>

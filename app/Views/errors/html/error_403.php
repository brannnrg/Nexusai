<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak | NexusAI Token Store</title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body class="auth-page">
    <header class="auth-topbar">
        <a class="brand" href="<?= site_url('dashboard') ?>">
            <span class="brand-mark">N</span>
            <span>NexusAI</span>
            <span class="brand-slash">/</span>
            <span class="brand-scope">Token Store</span>
        </a>
    </header>

    <main class="auth-center">
        <div class="card" style="width:100%; max-width:440px;">
            <span class="badge badge-danger" style="margin-bottom:12px;">HTTP 403</span>
            <h1 class="page-title" style="font-size:22px; margin-bottom:8px;">Akses Ditolak</h1>
            <p class="page-subtitle" style="margin-bottom:20px;">
                Akun Anda tidak memiliki izin administrator untuk membuka halaman ini.
            </p>
            <div class="page-actions">
                <a class="btn btn-primary btn-sm" href="<?= site_url('dashboard') ?>">Kembali ke Dashboard</a>
                <a class="btn btn-secondary btn-sm" href="<?= site_url('produk') ?>">Buka Katalog</a>
            </div>
        </div>
    </main>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'NexusAI Token Store') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/style.css?v=4') ?>">
</head>
<body>

<header class="console-header">
    <div class="wrap">
        <div class="header-top">
            <a class="brand" href="<?= site_url('/') ?>">
                <span class="brand-mark">N</span>
                <span>NexusAI</span>
                <span class="brand-slash">/</span>
                <span class="brand-scope">Token Store</span>
            </a>

            <div class="header-right">
                <a class="btn btn-subtle btn-sm" href="https://ergigibrani.my.id">&larr; <span class="hide-xs">ergigibrani.my.id</span><span class="show-xs">Profile</span></a>
                <a class="btn btn-subtle btn-sm hide-sm" href="#katalog">Katalog</a>
                <a class="btn btn-subtle btn-sm hide-sm" href="#provider">Provider</a>
                <a class="btn btn-secondary btn-sm" href="<?= site_url('login') ?>">Masuk</a>
                <a class="btn btn-primary btn-sm" href="<?= site_url('register') ?>">Daftar</a>
            </div>
        </div>
    </div>
</header>

<section class="store-hero">
    <div class="wrap">
        <div class="store-hero-grid">
            <div>
                <span class="badge badge-ok"><span class="dot dot-ok"></span> Katalog Aktif &middot; <?= esc($totalProduk) ?> Paket Tersedia</span>
                <h1 class="store-headline">Katalog API Token AI untuk Developer.</h1>
                <p class="store-lead">
                    Bandingkan kuota dan harga token dari Anthropic, Google DeepMind, OpenAI, Moonshot,
                    hingga DeepSeek dalam satu konsol bersih — lengkap dengan pemesanan lisensi dan penerbitan API key.
                </p>
                <div class="page-actions">
                    <a class="btn btn-primary" href="<?= site_url('register') ?>">Buat Akun &amp; Pesan</a>
                    <a class="btn btn-secondary" href="<?= site_url('login') ?>">Masuk ke Konsol</a>
                </div>
            </div>

            <div class="store-terminal">
                <div class="terminal-bar">
                    <span class="terminal-dots"><span></span><span></span><span></span></span>
                    <span>quickstart.sh</span>
                </div>
<pre><code>$ curl -X POST https://api.nexusai.local/v1/chat \
  -H "Authorization: Bearer nx_live_..." \
  -H "Content-Type: application/json" \
  -d '{"model": "CLD-FBL52-MAX", "prompt": "Halo"}'</code></pre>
                <div class="store-stats-row">
                    <div class="store-stat-cell">
                        <span class="store-stat-k">Paket Aktif</span>
                        <span class="store-stat-v"><?= esc($totalProduk) ?></span>
                    </div>
                    <div class="store-stat-cell">
                        <span class="store-stat-k">Provider AI</span>
                        <span class="store-stat-v"><?= esc($totalKategori) ?></span>
                    </div>
                    <div class="store-stat-cell">
                        <span class="store-stat-k">Mata Uang</span>
                        <span class="store-stat-v">IDR</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<main class="store-section" id="katalog">
    <div class="wrap">
        <div class="section-bar" style="margin-top:0;">
            <div>
                <h2 class="page-title" style="font-size:20px;">Paket Token Populer</h2>
                <p class="page-subtitle">Masuk ke konsol untuk memfilter, menyalin cURL, dan memesan lisensi.</p>
            </div>
            <a class="btn btn-secondary btn-sm" href="<?= site_url('login') ?>">Lihat Semua Paket &rarr;</a>
        </div>

        <div class="card-grid" style="margin-top:16px;">
            <?php foreach ($featured as $p): ?>
                <article class="token-card">
                    <?php if (! empty($p['foto'])): ?>
                        <img class="token-card-img"
                             src="<?= base_url('uploads/produk_token/' . $p['foto']) ?>"
                             alt="<?= esc($p['nama_paket']) ?>">
                    <?php endif ?>

                    <div class="token-card-top">
                        <span class="token-provider"><?= esc($p['provider']) ?></span>
                        <span class="badge-code"><?= esc($p['kode_token']) ?></span>
                    </div>

                    <h3 class="token-title"><?= esc($p['nama_paket']) ?></h3>

                    <div class="token-meta-row">
                        <span class="cell-mono"><?= esc($p['kuota_token']) ?></span>
                        <span class="token-stock">
                            <span class="dot <?= $p['stok'] < 5 ? 'dot-warn' : 'dot-ok' ?>"></span>
                            Stok <?= esc($p['stok']) ?>
                        </span>
                    </div>

                    <div class="token-card-foot">
                        <span class="token-price">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
                        <a class="btn btn-primary btn-sm" href="<?= site_url('login') ?>">Pesan</a>
                    </div>
                </article>
            <?php endforeach ?>
        </div>
    </div>
</main>

<section class="store-section store-section-alt" id="provider">
    <div class="wrap">
        <div class="section-bar" style="margin-top:0;">
            <div>
                <h2 class="page-title" style="font-size:20px;">Provider yang Didukung</h2>
                <p class="page-subtitle"><?= esc($totalKategori) ?> kategori model AI tersedia di database.</p>
            </div>
        </div>

        <div class="table-wrap" style="margin-top:14px;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="col-no" style="width:64px;">No</th>
                        <th>Provider</th>
                        <th>Kategori Seri Model</th>
                        <th style="width:130px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($kategori as $k): ?>
                        <tr>
                            <td class="cell-mono col-no"><?= $i++ ?></td>
                            <td class="cell-title"><?= esc($k['provider']) ?></td>
                            <td><?= esc($k['nama_kategori']) ?></td>
                            <td><span class="badge badge-ok"><span class="dot dot-ok"></span> Tersedia</span></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<footer class="store-footer">
    <div class="wrap store-footer-inner">
        <span>&copy; <?= date('Y') ?> NexusAI Token Store</span>
        <span class="cell-mono">CodeIgniter 4 &middot; MySQL</span>
    </div>
</footer>

</body>
</html>

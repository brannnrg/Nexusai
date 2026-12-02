<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Gallery Model AI</h1>
        <p class="page-subtitle">Pilih provider untuk menyaring paket token, lalu klik Pesan untuk melihat snippet cURL.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-secondary" href="<?= site_url('produk') ?>">Tampilan Tabel</a>
    </div>
</div>

<div class="filter-pills" role="navigation" aria-label="Filter provider">
    <a class="filter-pill <?= $kategoriId === 0 ? 'active' : '' ?>"
       href="<?= site_url('gallery') ?>">Semua</a>
    <?php foreach ($kategori as $k): ?>
        <a class="filter-pill <?= (int) $kategoriId === (int) $k['id'] ? 'active' : '' ?>"
           href="<?= site_url('gallery?kategori=' . $k['id']) ?>">
            <?= esc($k['provider']) ?>
        </a>
    <?php endforeach ?>
</div>

<?php if (empty($produk)): ?>
    <div class="card empty-state">Belum ada paket token pada kategori ini.</div>
<?php else: ?>
    <div class="card-grid">
        <?php foreach ($produk as $p): ?>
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

                <h2 class="token-title"><?= esc($p['nama_paket']) ?></h2>

                <div class="muted" style="font-size:12.5px;"><?= esc($p['nama_kategori']) ?></div>

                <div class="token-meta-row">
                    <span class="cell-mono"><?= esc($p['kuota_token']) ?></span>
                    <span class="token-stock">
                        <span class="dot <?= $p['stok'] < 5 ? 'dot-warn' : 'dot-ok' ?>"></span>
                        Stok <?= esc($p['stok']) ?>
                    </span>
                </div>

                <div class="token-card-foot">
                    <span class="token-price">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
                    <button type="button"
                            class="btn btn-primary btn-sm js-open-inspector"
                            data-id="<?= esc($p['id']) ?>"
                            data-kode="<?= esc($p['kode_token']) ?>"
                            data-nama="<?= esc($p['nama_paket']) ?>"
                            data-provider="<?= esc($p['provider']) ?>"
                            data-kuota="<?= esc($p['kuota_token']) ?>"
                            data-harga="<?= esc($p['harga']) ?>"
                            data-stok="<?= esc($p['stok']) ?>">
                        Pesan
                    </button>
                </div>
            </article>
        <?php endforeach ?>
    </div>
<?php endif ?>

<?= $this->endSection() ?>

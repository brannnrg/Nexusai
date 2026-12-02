<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$isAdmin = session()->get('role') === 'admin';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">
            Halo, <strong><?= esc(session()->get('nama')) ?></strong>.
            <?php if ($isAdmin): ?>
                Ringkasan pendapatan, antrean pesanan, inventaris token, dan akun pengguna.
            <?php else: ?>
                Pantau lisensi API key aktif, status pesanan, dan paket token terbaru.
            <?php endif ?>
        </p>
    </div>
    <div class="page-actions">
        <a class="btn btn-secondary" href="<?= site_url('gallery') ?>">Lihat Gallery</a>
        <a class="btn btn-primary" href="<?= site_url('produk') ?>">Buka Katalog</a>
    </div>
</div>

<?php if ($isAdmin): ?>
    <section class="kpi-grid" aria-label="Ringkasan statistik admin">
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Pendapatan Selesai</span>
                <span class="badge badge-ok"><span class="dot dot-ok"></span> Terverifikasi</span>
            </div>
            <div class="kpi-val sm">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></div>
            <div class="kpi-foot">
                <span>Transaksi disetujui</span>
                <a href="<?= site_url('admin/pesanan') ?>">Detail &rarr;</a>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Pesanan Pending</span>
                <span class="badge <?= (int) $pesananPending > 0 ? 'badge-warn' : 'badge-ok' ?>">
                    <?= (int) $pesananPending > 0 ? 'Perlu Proses' : 'Bersih' ?>
                </span>
            </div>
            <div class="kpi-val"><?= esc($pesananPending) ?></div>
            <div class="kpi-foot">
                <span>Menunggu aktivasi key</span>
                <a href="<?= site_url('admin/pesanan?status=pending') ?>">Proses &rarr;</a>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Paket Token</span>
                <span class="badge"><?= esc($totalKategori) ?> Provider</span>
            </div>
            <div class="kpi-val"><?= esc($totalProduk) ?></div>
            <div class="kpi-foot">
                <span><?= esc($stokMenipis) ?> paket stok menipis</span>
                <a href="<?= site_url('produk') ?>">Katalog &rarr;</a>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Pengguna</span>
                <span class="badge badge-dark">RBAC</span>
            </div>
            <div class="kpi-val"><?= esc($totalUser) ?></div>
            <div class="kpi-foot">
                <span>Admin &amp; pelanggan</span>
                <a href="<?= site_url('admin/pengguna') ?>">Kelola &rarr;</a>
            </div>
        </div>
    </section>
<?php else: ?>
    <section class="kpi-grid cols-3" aria-label="Ringkasan statistik pengguna">
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">API Key Aktif</span>
                <span class="badge badge-ok"><span class="dot dot-ok"></span> Siap Pakai</span>
            </div>
            <div class="kpi-val"><?= esc($pesananAktifUser) ?></div>
            <div class="kpi-foot">
                <span>Lisensi terverifikasi</span>
                <a href="<?= site_url('pesanan') ?>">Lihat Key &rarr;</a>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Pesanan Pending</span>
                <span class="badge <?= (int) $pesananPending > 0 ? 'badge-warn' : '' ?>">Antrean</span>
            </div>
            <div class="kpi-val"><?= esc($pesananPending) ?></div>
            <div class="kpi-foot">
                <span>Menunggu verifikasi admin</span>
                <a href="<?= site_url('pesanan') ?>">Riwayat &rarr;</a>
            </div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Katalog Tersedia</span>
                <span class="badge"><?= esc($totalKategori) ?> Provider</span>
            </div>
            <div class="kpi-val"><?= esc($totalProduk) ?></div>
            <div class="kpi-foot">
                <span>Paket API siap dipesan</span>
                <a href="<?= site_url('produk') ?>">Pesan &rarr;</a>
            </div>
        </div>
    </section>
<?php endif ?>

<div class="section-bar">
    <h2 class="section-heading"><?= $isAdmin ? 'Pesanan Terbaru' : 'Pesanan Terakhir Anda' ?></h2>
    <a class="section-link" href="<?= site_url($isAdmin ? 'admin/pesanan' : 'pesanan') ?>">Lihat semua &rarr;</a>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Invoice</th>
                <?php if ($isAdmin): ?><th>Pelanggan</th><?php endif ?>
                <th>Paket Token</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($pesananTerbaru)): ?>
                <tr>
                    <td colspan="<?= $isAdmin ? 6 : 5 ?>" class="empty-state">
                        Belum ada transaksi pesanan. Mulai dari menu <a href="<?= site_url('produk') ?>"><strong>Produk Token</strong></a>.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($pesananTerbaru as $o): ?>
                    <tr>
                        <td><span class="badge-code"><?= esc($o['kode_invoice']) ?></span></td>
                        <?php if ($isAdmin): ?>
                            <td>
                                <span class="cell-title"><?= esc($o['nama_user']) ?></span>
                                <span class="cell-sub"><?= esc($o['email_user']) ?></span>
                            </td>
                        <?php endif ?>
                        <td>
                            <span class="cell-title"><?= esc($o['nama_paket']) ?></span>
                            <span class="cell-sub"><?= esc($o['kode_token']) ?> &middot; <?= esc($o['provider']) ?></span>
                        </td>
                        <td class="cell-mono"><?= esc($o['jumlah']) ?>x</td>
                        <td class="cell-price">Rp <?= number_format($o['total_harga'], 0, ',', '.') ?></td>
                        <td>
                            <?php if ($o['status'] === 'selesai'): ?>
                                <span class="badge badge-ok"><span class="dot dot-ok"></span> Selesai</span>
                            <?php elseif ($o['status'] === 'pending'): ?>
                                <span class="badge badge-warn"><span class="dot dot-warn"></span> Pending</span>
                            <?php else: ?>
                                <span class="badge badge-danger"><span class="dot dot-danger"></span> Batal</span>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
        </tbody>
    </table>
</div>

<div class="section-bar">
    <h2 class="section-heading">Paket Token Terbaru</h2>
    <a class="section-link" href="<?= site_url('produk') ?>">Buka semua katalog &rarr;</a>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Paket</th>
                <th>Kategori</th>
                <th>Kuota</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($paketTerbaru)): ?>
                <tr>
                    <td colspan="7" class="empty-state">Belum ada data paket token.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($paketTerbaru as $p): ?>
                    <tr>
                        <td><span class="badge-code"><?= esc($p['kode_token']) ?></span></td>
                        <td><span class="cell-title"><?= esc($p['nama_paket']) ?></span></td>
                        <td>
                            <?= esc($p['nama_kategori']) ?>
                            <span class="cell-sub"><?= esc($p['provider']) ?></span>
                        </td>
                        <td class="cell-mono"><?= esc($p['kuota_token']) ?></td>
                        <td class="cell-price">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                        <td>
                            <span class="token-stock">
                                <span class="dot <?= $p['stok'] < 5 ? 'dot-warn' : 'dot-ok' ?>"></span>
                                <span class="cell-mono"><?= esc($p['stok']) ?></span>
                            </span>
                        </td>
                        <td>
                            <button type="button"
                                    class="btn btn-secondary btn-sm js-open-inspector"
                                    data-id="<?= esc($p['id']) ?>"
                                    data-kode="<?= esc($p['kode_token']) ?>"
                                    data-nama="<?= esc($p['nama_paket']) ?>"
                                    data-provider="<?= esc($p['provider']) ?>"
                                    data-kuota="<?= esc($p['kuota_token']) ?>"
                                    data-harga="<?= esc($p['harga']) ?>"
                                    data-stok="<?= esc($p['stok']) ?>">
                                Detail &amp; Pesan
                            </button>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>

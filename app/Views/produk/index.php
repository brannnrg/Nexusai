<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$isAdmin = session()->get('role') === 'admin';
$no      = 1 + ($pager->getCurrentPage() - 1) * $pager->getPerPage();
$sort    = $sort ?? '';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Produk Token</h1>
        <p class="page-subtitle">Cari paket kuota API, urutkan harga, salin cURL, atau buat pesanan langsung.</p>
    </div>
    <div class="page-actions">
        <?php if ($isAdmin): ?>
            <a class="btn btn-secondary" href="<?= site_url('produk/export') ?>">Export CSV</a>
            <a class="btn btn-primary" href="<?= site_url('produk/tambah') ?>">+ Tambah Paket</a>
        <?php else: ?>
            <a class="btn btn-secondary" href="<?= site_url('pesanan') ?>">Pesanan Saya</a>
        <?php endif ?>
    </div>
</div>

<form method="get" action="<?= site_url('produk') ?>" class="toolbar">
    <input type="text" name="q" value="<?= esc($keyword ?? '') ?>"
           placeholder="Cari kode, model, atau provider...">
    <select name="kategori" aria-label="Filter kategori">
        <option value="">Semua kategori</option>
        <?php foreach ($kategori as $k): ?>
            <option value="<?= $k['id'] ?>"
                <?= (int) $kategoriId === (int) $k['id'] ? 'selected' : '' ?>>
                <?= esc($k['nama_kategori']) ?>
            </option>
        <?php endforeach ?>
    </select>
    <select name="sort" aria-label="Urutkan">
        <option value="" <?= $sort === '' ? 'selected' : '' ?>>Urutkan: Terbaru</option>
        <option value="harga_asc" <?= $sort === 'harga_asc' ? 'selected' : '' ?>>Harga Termurah</option>
        <option value="harga_desc" <?= $sort === 'harga_desc' ? 'selected' : '' ?>>Harga Termahal</option>
        <option value="stok_desc" <?= $sort === 'stok_desc' ? 'selected' : '' ?>>Stok Terbanyak</option>
    </select>
    <button type="submit" class="btn btn-primary">Filter</button>
    <a class="btn btn-secondary" href="<?= site_url('produk') ?>">Reset</a>
</form>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:48px;">No</th>
                <th style="width:56px;">Foto</th>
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
            <?php if (empty($produk)): ?>
                <tr>
                    <td colspan="9" class="empty-state">
                        Tidak ada paket token yang cocok dengan pencarian Anda.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($produk as $p): ?>
                    <tr>
                        <td class="cell-mono"><?= $no++ ?></td>
                        <td>
                            <?php if (! empty($p['foto'])): ?>
                                <img class="thumb" alt="<?= esc($p['nama_paket']) ?>"
                                     src="<?= base_url('uploads/produk_token/' . $p['foto']) ?>">
                            <?php else: ?>
                                <div class="thumb-empty">AI</div>
                            <?php endif ?>
                        </td>
                        <td><span class="badge-code"><?= esc($p['kode_token']) ?></span></td>
                        <td>
                            <span class="cell-title"><?= esc($p['nama_paket']) ?></span>
                            <span class="cell-sub"><?= esc($p['provider']) ?></span>
                        </td>
                        <td><?= esc($p['nama_kategori']) ?></td>
                        <td class="cell-mono"><?= esc($p['kuota_token']) ?></td>
                        <td class="cell-price">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                        <td>
                            <span class="token-stock">
                                <span class="dot <?= $p['stok'] < 5 ? 'dot-warn' : 'dot-ok' ?>"></span>
                                <span class="cell-mono"><?= esc($p['stok']) ?></span>
                            </span>
                        </td>
                        <td>
                            <div class="cell-actions">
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
                                <?php if ($isAdmin): ?>
                                    <a class="btn btn-secondary btn-sm"
                                       href="<?= site_url('produk/edit/' . $p['id']) ?>">Edit</a>
                                    <?= form_open('produk/hapus/' . $p['id'], [
                                        'style'    => 'display:inline',
                                        'onsubmit' => "return confirm('Hapus paket token ini dari katalog?')",
                                    ]) ?>
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    <?= form_close() ?>
                                <?php endif ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
        </tbody>
    </table>
</div>

<?= $pager->only(['q', 'kategori', 'sort'])->links() ?>

<?= $this->endSection() ?>

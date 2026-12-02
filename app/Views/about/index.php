<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div>
        <h1 class="page-title">About NexusAI Token Store</h1>
        <p class="page-subtitle">Platform katalog dan distribusi paket API Token AI untuk pengembangan aplikasi dan riset.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary" href="<?= site_url('produk') ?>">Buka Katalog</a>
    </div>
</div>

<div class="about-grid">
    <div class="card">
        <h2 class="section-heading" style="margin-bottom:10px;">Tentang Platform</h2>
        <p style="margin:0 0 12px; color:var(--ink-secondary);">
            <strong>NexusAI Token Store</strong> menyatukan katalog kuota API dari berbagai penyedia model AI
            dalam satu konsol terpadu yang ringkas, terstruktur, dan mudah digunakan.
        </p>
        <p style="margin:0; color:var(--ink-secondary);">
            Dibangun menggunakan <strong>CodeIgniter 4</strong> dengan pemisahan hak akses <strong>Admin</strong>
            dan <strong>User</strong>, enkripsi password <code>bcrypt</code>, proteksi CSRF, throttling login,
            transaksi database atomik, serta 4 tabel relasional di MySQL.
        </p>
    </div>

    <div class="mini-grid">
        <div class="mini-card">
            <strong><?= esc($totalKategori) ?> Provider AI</strong>
            <p>Kategori model frontier &amp; open-weights terkurasi.</p>
        </div>
        <div class="mini-card">
            <strong><?= esc($totalProduk) ?> Paket Aktif</strong>
            <p>Kuota token beragam dengan pantauan stok langsung.</p>
        </div>
        <div class="mini-card">
            <strong>Kontrol RBAC</strong>
            <p>Pemisahan rute &amp; izin Admin vs User di sisi server.</p>
        </div>
        <div class="mini-card">
            <strong>CodeIgniter 4</strong>
            <p>Arsitektur MVC, Migrasi, Seeder, dan Export CSV.</p>
        </div>
    </div>
</div>

<div class="section-bar">
    <h2 class="section-heading">Daftar Provider AI</h2>
    <span class="muted"><?= esc($totalKategori) ?> kategori &middot; <?= esc($totalProduk) ?> paket</span>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:64px;">No</th>
                <th>Provider</th>
                <th>Nama Kategori</th>
            </tr>
        </thead>
        <tbody>
            <?php $idx = 1; foreach ($kategori as $k): ?>
                <tr>
                    <td class="cell-mono"><?= $idx++ ?></td>
                    <td class="cell-title"><?= esc($k['provider']) ?></td>
                    <td><?= esc($k['nama_kategori']) ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Kelola Kategori &amp; Provider AI</h1>
        <p class="page-subtitle">Tambah atau ubah provider serta seri model AI langsung dari konsol tanpa akses database manual.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-secondary" href="<?= site_url('produk/tambah') ?>">+ Tambah Paket Token</a>
    </div>
</div>

<div class="form-layout">
    <div class="card">
        <div class="card-header">
            <h2 class="section-heading">Daftar Kategori &amp; Provider</h2>
            <span class="badge"><?= count($kategori) ?> Provider</span>
        </div>

        <div class="table-wrap" style="border:none; border-radius:0;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width:52px;">ID</th>
                        <th>Provider</th>
                        <th>Nama Kategori Seri Model</th>
                        <th style="width:90px;">Paket</th>
                        <th style="width:170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($kategori)): ?>
                        <tr>
                            <td colspan="5" class="empty-state">Belum ada kategori terdaftar.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($kategori as $k): ?>
                            <tr>
                                <td class="cell-mono"><?= esc($k['id']) ?></td>
                                <td colspan="2">
                                    <form action="<?= site_url('admin/kategori/' . $k['id'] . '/update') ?>" method="post" class="inline-form">
                                        <?= csrf_field() ?>
                                        <input type="text" name="provider" value="<?= esc($k['provider']) ?>" required maxlength="100" aria-label="Provider" style="min-width:130px; flex:0.8;">
                                        <input type="text" name="nama_kategori" value="<?= esc($k['nama_kategori']) ?>" required maxlength="150" aria-label="Nama kategori" style="min-width:180px; flex:1.5;">
                                        <button type="submit" class="btn btn-secondary btn-sm">Simpan</button>
                                    </form>
                                </td>
                                <td class="cell-mono"><?= esc($k['jumlah_produk']) ?></td>
                                <td>
                                    <form action="<?= site_url('admin/kategori/' . $k['id'] . '/hapus') ?>" method="post" style="margin:0;" onsubmit="return confirm('Hapus kategori <?= esc($k['provider']) ?>?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-danger-ghost btn-sm" <?= (int) $k['jumlah_produk'] > 0 ? 'disabled title="Masih digunakan paket token"' : '' ?>>
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-padded">
        <h2 class="section-heading" style="margin-bottom:14px;">+ Tambah Provider Baru</h2>
        <form action="<?= site_url('admin/kategori/simpan') ?>" method="post" style="display:flex; flex-direction:column; gap:14px;">
            <?= csrf_field() ?>
            <div class="field">
                <label for="provider">Nama Provider AI</label>
                <input id="provider" type="text" name="provider" value="<?= esc(old('provider')) ?>" placeholder="Contoh: xAI / Meta Llama" required maxlength="100">
            </div>
            <div class="field">
                <label for="nama_kategori">Kategori Seri Model</label>
                <input id="nama_kategori" type="text" name="nama_kategori" value="<?= esc(old('nama_kategori')) ?>" placeholder="Contoh: Grok 3 Frontier Series" required maxlength="150">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Provider</button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

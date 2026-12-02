<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$errors = session('errors') ?? [];
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= esc($title) ?></h1>
        <p class="page-subtitle">Lengkapi kode token, kuota, harga dalam Rupiah, dan jumlah stok lisensi.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-secondary" href="<?= site_url('produk') ?>">&larr; Kembali ke Katalog</a>
    </div>
</div>

<div class="form-layout">
    <div class="card">
        <?= form_open_multipart($aksi) ?>

            <div class="form-grid">
                <div class="field">
                    <label for="kode_token">Kode Token</label>
                    <input id="kode_token" type="text" name="kode_token"
                           placeholder="Contoh: CLD-OP55-MAX"
                           value="<?= old('kode_token', esc($produk['kode_token'] ?? '')) ?>">
                    <?php if (isset($errors['kode_token'])): ?>
                        <small class="error"><?= esc($errors['kode_token']) ?></small>
                    <?php endif ?>
                </div>

                <div class="field">
                    <label for="kategori_id">Kategori / Provider AI</label>
                    <select id="kategori_id" name="kategori_id">
                        <option value="">-- Pilih kategori --</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id'] ?>"
                                <?= old('kategori_id', $produk['kategori_id'] ?? '') == $k['id'] ? 'selected' : '' ?>>
                                <?= esc($k['nama_kategori']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                    <?php if (isset($errors['kategori_id'])): ?>
                        <small class="error"><?= esc($errors['kategori_id']) ?></small>
                    <?php endif ?>
                </div>

                <div class="field full">
                    <label for="nama_paket">Nama Paket</label>
                    <input id="nama_paket" type="text" name="nama_paket"
                           placeholder="Contoh: Claude Opus 5.5 (Max) Agentic Coding"
                           value="<?= old('nama_paket', esc($produk['nama_paket'] ?? '')) ?>">
                    <?php if (isset($errors['nama_paket'])): ?>
                        <small class="error"><?= esc($errors['nama_paket']) ?></small>
                    <?php endif ?>
                </div>

                <div class="field">
                    <label for="kuota_token">Kuota Token</label>
                    <input id="kuota_token" type="text" name="kuota_token"
                           placeholder="Contoh: 2.000.000 Token API"
                           value="<?= old('kuota_token', esc($produk['kuota_token'] ?? '')) ?>">
                    <?php if (isset($errors['kuota_token'])): ?>
                        <small class="error"><?= esc($errors['kuota_token']) ?></small>
                    <?php endif ?>
                </div>

                <div class="field">
                    <label for="harga">Harga (Rp)</label>
                    <input id="harga" type="text" name="harga"
                           placeholder="Contoh: 250000"
                           value="<?= old('harga', esc($produk['harga'] ?? '')) ?>">
                    <?php if (isset($errors['harga'])): ?>
                        <small class="error"><?= esc($errors['harga']) ?></small>
                    <?php endif ?>
                </div>

                <div class="field">
                    <label for="stok">Stok Lisensi</label>
                    <input id="stok" type="text" name="stok"
                           placeholder="Contoh: 15"
                           value="<?= old('stok', esc($produk['stok'] ?? '')) ?>">
                    <?php if (isset($errors['stok'])): ?>
                        <small class="error"><?= esc($errors['stok']) ?></small>
                    <?php endif ?>
                </div>

                <div class="field full">
                    <label for="foto">Foto Paket (JPG/PNG, maks 1 MB, opsional)</label>
                    <?php if (! empty($produk['foto'])): ?>
                        <div style="display:flex; align-items:center; gap:10px; margin-bottom:4px;">
                            <img class="thumb" alt="Foto saat ini"
                                 src="<?= base_url('uploads/produk_token/' . $produk['foto']) ?>">
                            <span class="muted">Foto saat ini. Pilih file baru jika ingin mengganti.</span>
                        </div>
                    <?php endif ?>
                    <input id="foto" type="file" name="foto" accept=".jpg,.jpeg,.png">
                    <?php if (isset($errors['foto'])): ?>
                        <small class="error"><?= esc($errors['foto']) ?></small>
                    <?php endif ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Paket</button>
                <a class="btn btn-secondary" href="<?= site_url('produk') ?>">Batal</a>
            </div>

        <?= form_close() ?>
    </div>

    <aside class="card">
        <h3 class="section-heading">Panduan Validasi</h3>
        <ul class="guide-list">
            <li><strong>Kode Token</strong> wajib unik (3–20 karakter), contoh: <code>GMN-4CRB-MAX</code>.</li>
            <li><strong>Harga</strong> angka bulat tanpa titik/koma, minimal Rp 1.000.</li>
            <li><strong>Stok</strong> di bawah 5 otomatis ditandai indikator kuning di katalog.</li>
            <li><strong>Foto</strong> bersifat opsional (JPG/PNG maks. 1 MB).</li>
        </ul>
    </aside>
</div>

<?= $this->endSection() ?>

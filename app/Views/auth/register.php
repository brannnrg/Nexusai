<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="auth-heading">
    <h1>Buat Akun Baru</h1>
    <p>Daftar untuk menjelajahi katalog dan memesan paket API token AI.</p>
</div>

<form action="<?= site_url('register') ?>" method="post" class="auth-card">
    <?= csrf_field() ?>

    <div class="field">
        <label for="nama">Nama Lengkap</label>
        <input id="nama" type="text" name="nama" value="<?= esc(old('nama')) ?>" placeholder="Budi Santoso" required autocomplete="name">
    </div>

    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?= esc(old('email')) ?>" placeholder="nama@domain.com" required autocomplete="email">
    </div>

    <div class="field">
        <label for="password">Password (min. 8 karakter)</label>
        <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password">
    </div>

    <div class="field">
        <label for="password_confirm">Konfirmasi Password</label>
        <input id="password_confirm" type="password" name="password_confirm" placeholder="Ulangi password" required autocomplete="new-password">
    </div>

    <button type="submit" class="btn btn-primary btn-block" style="margin-top:4px;">Daftar</button>
</form>

<p class="auth-switch">
    Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk di sini</a>
</p>

<?= $this->endSection() ?>

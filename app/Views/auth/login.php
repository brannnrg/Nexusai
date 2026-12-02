<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="auth-heading">
    <h1>Masuk ke NexusAI</h1>
    <p>Gunakan email dan password terdaftar untuk membuka konsol katalog.</p>
</div>

<form action="<?= site_url('login') ?>" method="post" class="auth-card">
    <?= csrf_field() ?>

    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?= esc(old('email')) ?>" placeholder="nama@domain.com" required autocomplete="email">
    </div>

    <div class="field">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
    </div>

    <button type="submit" class="btn btn-primary btn-block" style="margin-top:4px;">Masuk</button>
</form>

<p class="auth-switch">
    Belum punya akun? <a href="<?= site_url('register') ?>">Daftar sekarang</a>
</p>

<?= $this->endSection() ?>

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

    <div class="field">
        <label for="captcha">Verifikasi CAPTCHA</label>
        <div class="captcha-row">
            <img id="captchaImg" class="captcha-img" src="<?= site_url('captcha') ?>?t=<?= time() ?>" alt="Gambar kode CAPTCHA" width="200" height="56">
            <button type="button" id="captchaReload" class="btn btn-secondary btn-sm captcha-reload" title="Muat ulang gambar CAPTCHA">
                &#8635; Ganti
            </button>
        </div>
        <input id="captcha" type="text" name="captcha" placeholder="Ketik 5 karakter di gambar" maxlength="5" required autocomplete="off" autocapitalize="characters" style="font-family:var(--font-mono); letter-spacing:0.18em; text-transform:uppercase;">
    </div>

    <button type="submit" class="btn btn-primary btn-block" style="margin-top:4px;">Masuk</button>
</form>

<p class="auth-switch">
    Belum punya akun? <a href="<?= site_url('register') ?>">Daftar sekarang</a>
</p>

<script>
    (function () {
        var btn = document.getElementById('captchaReload');
        var img = document.getElementById('captchaImg');
        var input = document.getElementById('captcha');
        if (!btn || !img) return;
        btn.addEventListener('click', function () {
            img.src = '<?= site_url('captcha') ?>?t=' + Date.now();
            if (input) {
                input.value = '';
                input.focus();
            }
        });
    })();
</script>

<?= $this->endSection() ?>

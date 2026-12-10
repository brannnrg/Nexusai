<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Profil &amp; Keamanan Akun</h1>
        <p class="page-subtitle">Perbarui identitas tampilan atau ganti password akun NexusAI Anda.</p>
    </div>
    <div class="page-actions">
        <span class="badge <?= $user['role'] === 'admin' ? 'badge-dark' : '' ?>">Role: <?= esc(strtoupper($user['role'])) ?></span>
    </div>
</div>

<div class="form-grid">
    <div class="card card-padded">
        <h2 class="section-heading" style="margin-bottom:14px;">Informasi Akun</h2>
        <form action="<?= site_url('profil/update') ?>" method="post" style="display:flex; flex-direction:column; gap:14px;">
            <?= csrf_field() ?>
            <div class="field">
                <label for="pNama">Nama Lengkap</label>
                <input id="pNama" type="text" name="nama" value="<?= esc($user['nama']) ?>" required minlength="3" maxlength="100">
            </div>
            <div class="field">
                <label for="pEmail">Email Terdaftar</label>
                <input id="pEmail" type="email" value="<?= esc($user['email']) ?>" disabled style="background:var(--bg-muted); color:var(--ink-muted);">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Profil</button>
        </form>
    </div>

    <div class="card card-padded">
        <h2 class="section-heading" style="margin-bottom:14px;">Ganti Password</h2>
        <form action="<?= site_url('profil/password') ?>" method="post" style="display:flex; flex-direction:column; gap:14px;">
            <?= csrf_field() ?>
            <div class="field">
                <label for="pLama">Password Lama</label>
                <input id="pLama" type="password" name="password_lama" required autocomplete="current-password">
            </div>
            <div class="field">
                <label for="pBaru">Password Baru (min. 8 karakter)</label>
                <input id="pBaru" type="password" name="password_baru" required minlength="8" autocomplete="new-password">
            </div>
            <div class="field">
                <label for="pKonf">Konfirmasi Password Baru</label>
                <input id="pKonf" type="password" name="password_konfirmasi" required minlength="8" autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-secondary">Perbarui Password</button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

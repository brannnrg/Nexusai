<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Kelola Pengguna</h1>
        <p class="page-subtitle">Tambah akun baru, atur hak akses Admin/User, atau hapus akun yang tidak terpakai.</p>
    </div>
    <div class="page-actions">
        <span class="badge"><?= count($users) ?> Akun Terdaftar</span>
    </div>
</div>

<div class="form-layout form-layout-wide">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:56px;">ID</th>
                    <th>Nama &amp; Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="4" class="empty-state">Belum ada pengguna terdaftar.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <?php
                            $isSelf = (int) $u['id'] === (int) session()->get('user_id');
                            $jmlPesanan = (int) ($u['jumlah_pesanan'] ?? 0);
                        ?>
                        <tr>
                            <td class="cell-mono">#<?= esc($u['id']) ?></td>
                            <td>
                                <span class="cell-title"><?= esc($u['nama']) ?></span>
                                <span class="cell-sub cell-mono"><?= esc($u['email']) ?></span>
                            </td>
                            <td>
                                <span class="badge <?= $u['role'] === 'admin' ? 'badge-dark' : '' ?>">
                                    <?= esc($u['role']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($isSelf): ?>
                                    <span class="muted">Akun sendiri</span>
                                <?php else: ?>
                                    <div class="cell-actions">
                                        <form action="<?= site_url('admin/pengguna/' . $u['id'] . '/role') ?>" method="post"
                                              class="inline-role-form">
                                            <?= csrf_field() ?>
                                            <select name="role" aria-label="Pilih role untuk <?= esc($u['nama']) ?>">
                                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                                                <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>user</option>
                                            </select>
                                            <button type="submit" class="btn btn-secondary btn-sm">Simpan</button>
                                        </form>
                                        <form action="<?= site_url('admin/pengguna/' . $u['id'] . '/hapus') ?>" method="post" style="display:inline"
                                              onsubmit="return confirm('Hapus akun <?= esc($u['nama'], 'js') ?>?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                <?= $jmlPesanan > 0 ? 'disabled title="Masih memiliki ' . $jmlPesanan . ' pesanan"' : '' ?>>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php endif ?>
            </tbody>
        </table>
    </div>

    <aside class="form-card">
        <h2 style="margin:0 0 14px; font-size:16px; font-weight:600;">+ Tambah Pengguna Baru</h2>
        <form action="<?= site_url('admin/pengguna/simpan') ?>" method="post">
            <?= csrf_field() ?>
            <div class="field">
                <label for="nama">Nama Lengkap</label>
                <input id="nama" type="text" name="nama" value="<?= esc(old('nama')) ?>" placeholder="Contoh: Andi Developer" required minlength="3" maxlength="100">
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="<?= esc(old('email')) ?>" placeholder="nama@domain.com" required maxlength="150">
            </div>
            <div class="field">
                <label for="password">Password (min. 8 karakter)</label>
                <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
            </div>
            <div class="field">
                <label for="role">Hak Akses (Role)</label>
                <select id="role" name="role">
                    <option value="user" <?= old('role') === 'user' ? 'selected' : '' ?>>user</option>
                    <option value="admin" <?= old('role') === 'admin' ? 'selected' : '' ?>>admin</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Simpan Pengguna</button>
        </form>
    </aside>
</div>

<?= $this->endSection() ?>

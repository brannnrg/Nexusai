<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Kelola Pengguna</h1>
        <p class="page-subtitle">Atur hak akses akun terdaftar antara Admin dan User.</p>
    </div>
    <div class="page-actions">
        <span class="badge"><?= count($users) ?> Akun Terdaftar</span>
    </div>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:64px;">ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Ubah Role</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="5" class="empty-state">Belum ada pengguna terdaftar.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="cell-mono">#<?= esc($u['id']) ?></td>
                        <td class="cell-title"><?= esc($u['nama']) ?></td>
                        <td class="cell-mono"><?= esc($u['email']) ?></td>
                        <td>
                            <span class="badge <?= $u['role'] === 'admin' ? 'badge-dark' : '' ?>">
                                <?= esc($u['role']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ((int) $u['id'] === (int) session()->get('user_id')): ?>
                                <span class="muted">Akun sendiri</span>
                            <?php else: ?>
                                <form action="<?= site_url('admin/pengguna/' . $u['id'] . '/role') ?>" method="post"
                                      class="inline-role-form">
                                    <?= csrf_field() ?>
                                    <select name="role" aria-label="Pilih role untuk <?= esc($u['nama']) ?>">
                                        <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                                        <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>user</option>
                                    </select>
                                    <button type="submit" class="btn btn-secondary btn-sm">Simpan</button>
                                </form>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>

<?php
/**
 * Layout Utama Aplikasi NexusAI Token Store (`app/Views/layouts/main.php`).
 *
 * Menggunakan konsep Clean Developer Console (monokrom, topbar + tab navigasi horizontal):
 * 1. Mode Terautentikasi ($loggedIn = true): Sticky Console Header + Tab Bar + Main Canvas + Inspector Drawer.
 * 2. Mode Tamu ($loggedIn = false)         : Halaman autentikasi terpusat (Login & Register).
 */
$loggedIn = (bool) session()->get('logged_in');
$role     = (string) session()->get('role');
$nama     = (string) session()->get('nama');
$email    = (string) session()->get('email');

// Inisial 1-2 huruf untuk avatar pengguna di pojok kanan atas
$initial = $nama !== '' ? mb_strtoupper(mb_substr($nama, 0, 1)) : 'U';

// Deteksi rute aktif untuk garis bawah tab navigasi
$path = trim((string) service('uri')->getPath(), '/');
$isActive = static function (string $prefix) use ($path): bool {
    return $path === $prefix || str_starts_with($path, $prefix . '/');
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'NexusAI Token Store') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/style.css?v=5') ?>">
</head>
<body>

<?php if ($loggedIn): ?>
    <header class="console-header">
        <div class="wrap">
            <div class="header-top">
                <a class="brand" href="<?= site_url('dashboard') ?>">
                    <span class="brand-mark">N</span>
                    <span>NexusAI</span>
                    <span class="brand-slash">/</span>
                    <span class="brand-scope">Token Store</span>
                </a>

                <div class="header-right">
                    <a class="btn btn-subtle btn-sm" href="https://ergigibrani.my.id">&larr; <span class="hide-xs">ergigibrani.my.id</span><span class="show-xs">Profile</span></a>
                    <?php if ($role === 'admin' && ! $isActive('produk/tambah')): ?>
                        <a class="btn btn-primary btn-sm" href="<?= site_url('produk/tambah') ?>">+ <span class="hide-xs">Tambah Paket</span><span class="show-xs">Paket</span></a>
                    <?php endif ?>

                    <div class="user-pill" title="<?= esc($email) ?>">
                        <span class="user-avatar"><?= esc($initial) ?></span>
                        <span class="user-pill-name"><?= esc($nama) ?></span>
                        <span class="badge <?= $role === 'admin' ? 'badge-dark' : '' ?>"><?= esc($role) ?></span>
                    </div>

                    <form action="<?= site_url('logout') ?>" method="post" style="margin:0;">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-secondary btn-sm">Keluar</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="header-tabs-wrap">
            <div class="wrap">
                <nav class="header-tabs" aria-label="Navigasi utama">
                    <a class="tab-link <?= $isActive('dashboard') ? 'active' : '' ?>" href="<?= site_url('dashboard') ?>">Dashboard</a>
                    <a class="tab-link <?= $isActive('produk') ? 'active' : '' ?>" href="<?= site_url('produk') ?>">Produk Token</a>
                    <a class="tab-link <?= $isActive('gallery') ? 'active' : '' ?>" href="<?= site_url('gallery') ?>">Gallery</a>
                    <a class="tab-link <?= $isActive('pesanan') ? 'active' : '' ?>" href="<?= site_url('pesanan') ?>">Pesanan Saya</a>
                    <a class="tab-link <?= $isActive('profil') ? 'active' : '' ?>" href="<?= site_url('profil') ?>">Profil</a>
                    <a class="tab-link <?= $isActive('about') ? 'active' : '' ?>" href="<?= site_url('about') ?>">About</a>

                    <?php if ($role === 'admin'): ?>
                        <?php $pendingBadge = (new \App\Models\PesananTokenModel())->where('status', 'pending')->countAllResults(); ?>
                        <span class="tab-divider" aria-hidden="true"></span>
                        <a class="tab-link <?= $isActive('admin/pesanan') ? 'active' : '' ?>" href="<?= site_url('admin/pesanan') ?>">
                            Kelola Pesanan
                            <?php if ($pendingBadge > 0): ?>
                                <span class="tab-badge"><?= esc($pendingBadge) ?></span>
                            <?php endif ?>
                        </a>
                        <a class="tab-link <?= $isActive('admin/kategori') ? 'active' : '' ?>" href="<?= site_url('admin/kategori') ?>">Kelola Kategori</a>
                        <a class="tab-link <?= $isActive('admin/pengguna') ? 'active' : '' ?>" href="<?= site_url('admin/pengguna') ?>">Kelola Pengguna</a>
                    <?php endif ?>
                </nav>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="wrap">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-error">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif ?>

            <?php if (session()->getFlashdata('errors') && is_array(session()->getFlashdata('errors'))): ?>
                <div class="alert alert-error">
                    <strong>Periksa kembali input Anda:</strong>
                    <ul>
                        <?php foreach (session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>

            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <!-- Slide-Over Detail & Pemesanan Paket Token -->
    <div class="drawer-backdrop" id="drawerBackdrop" aria-hidden="true"></div>
    <aside class="inspector-drawer" id="inspectorDrawer" aria-label="Detail & Pemesanan Paket Token" aria-hidden="true">
        <div class="drawer-header">
            <div>
                <div class="muted" id="insProvider">Provider</div>
                <h2 class="drawer-title" id="insNama">Nama Paket</h2>
            </div>
            <button type="button" class="btn btn-secondary btn-sm" id="drawerClose" aria-label="Tutup panel">Tutup</button>
        </div>

        <div class="drawer-body">
            <div class="drawer-spec-grid">
                <div class="drawer-spec-cell">
                    <div class="kpi-label">Kode Token</div>
                    <div style="display:flex; align-items:center; gap:6px; margin-top:6px;">
                        <span class="badge-code" id="insKode">-</span>
                        <button type="button" class="btn btn-secondary btn-sm" id="insCopyKode">Salin</button>
                    </div>
                </div>
                <div class="drawer-spec-cell">
                    <div class="kpi-label">Kuota API</div>
                    <div class="cell-mono" style="margin-top:8px; font-weight:600;" id="insKuota">-</div>
                </div>
                <div class="drawer-spec-cell">
                    <div class="kpi-label">Harga Satuan</div>
                    <div class="cell-price" style="margin-top:8px; font-size:15px;" id="insHargaText">-</div>
                </div>
                <div class="drawer-spec-cell">
                    <div class="kpi-label">Stok Tersedia</div>
                    <div class="cell-mono" style="margin-top:8px; font-weight:600;" id="insStokText">-</div>
                </div>
            </div>

            <div>
                <div class="drawer-section-head">
                    <span class="section-heading">Contoh Request cURL</span>
                    <button type="button" class="btn btn-secondary btn-sm" id="insCopyCurl">Salin cURL</button>
                </div>
                <pre class="code-box"><code id="insCurlCode"></code></pre>
            </div>

            <div>
                <div class="drawer-section-head">
                    <span class="section-heading">Pesan Paket Ini</span>
                </div>
                <form action="<?= site_url('pesanan/buat') ?>" method="post" class="drawer-order-form" id="insOrderForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="produk_id" id="insProdukId" value="">

                    <div class="form-grid" style="margin-bottom:14px;">
                        <div class="field">
                            <label for="insJumlah">Jumlah Lisensi</label>
                            <input id="insJumlah" type="number" name="jumlah" min="1" max="20" value="1" required>
                        </div>
                        <div class="field">
                            <label>Estimasi Total</label>
                            <div class="drawer-total-box" id="insTotalText">Rp 0</div>
                        </div>
                        <div class="field full">
                            <label for="insCatatan">Catatan (Opsional)</label>
                            <input id="insCatatan" type="text" name="catatan" maxlength="255" placeholder="Contoh: Untuk integrasi aplikasi UAS">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" id="insSubmitBtn">Buat Pesanan</button>
                </form>
            </div>
        </div>
    </aside>

    <div class="toast-msg" id="toastMsg" role="status" aria-live="polite"></div>

    <script>
        /**
         * Skrip Interaksi Client-Side Utama (Vanilla JS tanpa dependency eksternal):
         * 1. Notifikasi toast & utilitas salin-ke-clipboard (API key, kode token, snippet cURL).
         * 2. Slide-Over Inspector Drawer untuk melihat detail paket & membuat pesanan secara instan.
         */
        (function () {
            // 1. Notifikasi toast singkat di pojok kanan bawah
            var toast = document.getElementById('toastMsg');
            var toastTimer = null;
            window.showToast = function (text) {
                if (!toast) return;
                toast.textContent = text;
                toast.classList.add('show');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(function () {
                    toast.classList.remove('show');
                }, 2200);
            };

            // Utilitas salin teks ke clipboard dengan fallback execCommand
            function copyText(text, label) {
                if (!text) return;
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text).then(function () {
                        window.showToast(label + ' disalin ke clipboard');
                    });
                } else {
                    var ta = document.createElement('textarea');
                    ta.value = text;
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    document.body.removeChild(ta);
                    window.showToast(label + ' disalin ke clipboard');
                }
            }

            // Event delegation untuk semua tombol beratribut [data-copy]
            document.addEventListener('click', function (e) {
                var copyBtn = e.target.closest('[data-copy]');
                if (copyBtn) {
                    copyText(copyBtn.getAttribute('data-copy'), copyBtn.getAttribute('data-copy-label') || 'Teks');
                }
            });

            // 2. Kontrol Slide-Over Inspector Drawer
            var drawer = document.getElementById('inspectorDrawer');
            var drawerBackdrop = document.getElementById('drawerBackdrop');
            var drawerClose = document.getElementById('drawerClose');
            var currentPrice = 0;

            function formatRp(n) {
                return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
            }

            function closeDrawer() {
                if (!drawer || !drawerBackdrop) return;
                drawer.classList.remove('open');
                drawerBackdrop.classList.remove('open');
                drawer.setAttribute('aria-hidden', 'true');
            }

            // Mengisi panel drawer dari atribut data-* pada tombol pemicu (.js-open-inspector)
            function openInspector(btn) {
                if (!drawer || !drawerBackdrop) return;
                var id       = btn.getAttribute('data-id');
                var kode     = btn.getAttribute('data-kode');
                var nama     = btn.getAttribute('data-nama');
                var provider = btn.getAttribute('data-provider');
                var kuota    = btn.getAttribute('data-kuota');
                var harga    = parseInt(btn.getAttribute('data-harga') || '0', 10);
                var stok     = parseInt(btn.getAttribute('data-stok') || '0', 10);

                currentPrice = harga;

                document.getElementById('insProvider').textContent = provider || 'AI Provider';
                document.getElementById('insNama').textContent = nama || '-';
                document.getElementById('insKode').textContent = kode || '-';
                document.getElementById('insKuota').textContent = kuota || '-';
                document.getElementById('insHargaText').textContent = formatRp(harga);
                document.getElementById('insStokText').textContent = stok + ' lisensi';
                document.getElementById('insProdukId').value = id || '';

                var jumlahInput = document.getElementById('insJumlah');
                var submitBtn = document.getElementById('insSubmitBtn');
                jumlahInput.value = stok > 0 ? 1 : 0;
                jumlahInput.max = Math.min(20, Math.max(1, stok));
                submitBtn.disabled = stok <= 0;
                submitBtn.textContent = stok > 0 ? 'Buat Pesanan' : 'Stok Sedang Habis';
                document.getElementById('insTotalText').textContent = formatRp(stok > 0 ? harga : 0);

                var curl = 'curl -X POST https://api.nexusai.local/v1/chat/completions \\\n'
                    + '  -H "Authorization: Bearer $NEXUS_API_KEY" \\\n'
                    + '  -H "Content-Type: application/json" \\\n'
                    + '  -d \'{"model": "' + kode + '", "messages": [{"role": "user", "content": "Halo!"}]}\'';
                document.getElementById('insCurlCode').textContent = curl;

                drawer.classList.add('open');
                drawerBackdrop.classList.add('open');
                drawer.setAttribute('aria-hidden', 'false');
            }

            document.addEventListener('click', function (e) {
                var trigger = e.target.closest('.js-open-inspector');
                if (trigger) {
                    openInspector(trigger);
                }
            });

            if (drawerClose) drawerClose.addEventListener('click', closeDrawer);
            if (drawerBackdrop) drawerBackdrop.addEventListener('click', closeDrawer);
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeDrawer();
            });

            // Hitung ulang estimasi total harga secara real-time saat jumlah diubah
            var jumlahEl = document.getElementById('insJumlah');
            if (jumlahEl) {
                jumlahEl.addEventListener('input', function () {
                    var qty = Math.max(1, parseInt(this.value || '1', 10));
                    document.getElementById('insTotalText').textContent = formatRp(currentPrice * qty);
                });
            }

            var copyKodeBtn = document.getElementById('insCopyKode');
            if (copyKodeBtn) {
                copyKodeBtn.addEventListener('click', function () {
                    copyText(document.getElementById('insKode').textContent, 'Kode token');
                });
            }

            var copyCurlBtn = document.getElementById('insCopyCurl');
            if (copyCurlBtn) {
                copyCurlBtn.addEventListener('click', function () {
                    copyText(document.getElementById('insCurlCode').textContent, 'Snippet cURL');
                });
            }
        })();
    </script>

<?php else: ?>
    <div class="auth-page">
        <header class="auth-topbar">
            <a class="brand" href="<?= site_url('/') ?>">
                <span class="brand-mark">N</span>
                <span>NexusAI</span>
                <span class="brand-slash">/</span>
                <span class="brand-scope">Token Store</span>
            </a>
            <div style="display:flex; align-items:center; gap:6px;">
                <a class="btn btn-subtle btn-sm" href="https://ergigibrani.my.id">&larr; <span class="hide-xs">ergigibrani.my.id</span><span class="show-xs">Profile</span></a>
                <a class="btn btn-secondary btn-sm" href="<?= site_url('/') ?>"><span><span class="hide-xs">Kembali ke </span>Beranda</span></a>
            </div>
        </header>

        <main class="auth-center">
            <div class="auth-box">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                        <?= esc(session()->getFlashdata('success')) ?>
                    </div>
                <?php endif ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-error">
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif ?>

                <?php if (session()->getFlashdata('errors') && is_array(session()->getFlashdata('errors'))): ?>
                    <div class="alert alert-error">
                        <strong>Periksa kembali input Anda:</strong>
                        <ul>
                            <?php foreach (session()->getFlashdata('errors') as $err): ?>
                                <li><?= esc($err) ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif ?>

                <?= $this->renderSection('content') ?>
            </div>
        </main>
    </div>
<?php endif ?>

</body>
</html>

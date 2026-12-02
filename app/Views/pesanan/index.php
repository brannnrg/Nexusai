<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Pesanan Saya</h1>
        <p class="page-subtitle">Pantau status pesanan dan salin API key voucher setelah diverifikasi Admin.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary" href="<?= site_url('produk') ?>">+ Pesan Paket Baru</a>
    </div>
</div>

<section class="kpi-grid cols-3">
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">API Key Aktif</span>
            <span class="badge badge-ok"><span class="dot dot-ok"></span> Terbit</span>
        </div>
        <div class="kpi-val"><?= esc($totalAktif) ?></div>
        <div class="kpi-foot"><span>Pesanan berstatus selesai</span></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Menunggu Verifikasi</span>
            <span class="badge <?= (int) $totalPending > 0 ? 'badge-warn' : '' ?>">Pending</span>
        </div>
        <div class="kpi-val"><?= esc($totalPending) ?></div>
        <div class="kpi-foot"><span>Sedang ditinjau administrator</span></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Total Belanja Aktif</span>
            <span class="badge">IDR</span>
        </div>
        <div class="kpi-val sm">Rp <?= number_format($totalBelanja, 0, ',', '.') ?></div>
        <div class="kpi-foot"><span>Akumulasi lisensi aktif</span></div>
    </div>
</section>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Paket Token</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Status</th>
                <th>API Key Voucher</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="6" class="empty-state">
                        Belum ada pesanan. Buka <a href="<?= site_url('produk') ?>"><strong>Produk Token</strong></a> untuk membuat pesanan pertama Anda.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td>
                            <span class="badge-code"><?= esc($o['kode_invoice']) ?></span>
                            <span class="cell-sub cell-mono"><?= esc(date('d M Y, H:i', strtotime((string) $o['created_at']))) ?></span>
                        </td>
                        <td>
                            <span class="cell-title"><?= esc($o['nama_paket']) ?></span>
                            <span class="cell-sub"><?= esc($o['kode_token']) ?> &middot; <?= esc($o['kuota_token']) ?></span>
                            <?php if (! empty($o['catatan'])): ?>
                                <span class="cell-sub">Catatan: <?= esc($o['catatan']) ?></span>
                            <?php endif ?>
                        </td>
                        <td class="cell-mono"><?= esc($o['jumlah']) ?>x</td>
                        <td class="cell-price">Rp <?= number_format($o['total_harga'], 0, ',', '.') ?></td>
                        <td>
                            <?php if ($o['status'] === 'selesai'): ?>
                                <span class="badge badge-ok"><span class="dot dot-ok"></span> Selesai</span>
                            <?php elseif ($o['status'] === 'pending'): ?>
                                <span class="badge badge-warn"><span class="dot dot-warn"></span> Pending</span>
                            <?php else: ?>
                                <span class="badge badge-danger"><span class="dot dot-danger"></span> Batal</span>
                            <?php endif ?>
                        </td>
                        <td>
                            <?php if ($o['status'] === 'selesai' && ! empty($o['api_key_voucher'])): ?>
                                <div class="key-pill">
                                    <code><?= esc(substr($o['api_key_voucher'], 0, 14) . '••••••••') ?></code>
                                    <button type="button"
                                            class="btn btn-secondary btn-sm"
                                            data-copy="<?= esc($o['api_key_voucher']) ?>"
                                            data-copy-label="API Key">
                                        Salin Key
                                    </button>
                                </div>
                            <?php elseif ($o['status'] === 'pending'): ?>
                                <span class="muted">Menunggu aktivasi admin</span>
                            <?php else: ?>
                                <span class="muted">-</span>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>

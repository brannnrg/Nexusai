<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Kelola Pesanan</h1>
        <p class="page-subtitle">Setujui pesanan untuk menerbitkan API key voucher, atau batalkan untuk mengembalikan stok.</p>
    </div>
    <div class="page-actions">
        <span class="badge"><?= count($orders) ?> Pesanan</span>
    </div>
</div>

<section class="kpi-grid cols-3">
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Pendapatan Terverifikasi</span>
            <span class="badge badge-ok">Selesai</span>
        </div>
        <div class="kpi-val sm">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></div>
        <div class="kpi-foot"><span><?= esc($totalSelesai) ?> pesanan disetujui</span></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Antrean Pending</span>
            <span class="badge <?= (int) $totalPending > 0 ? 'badge-warn' : 'badge-ok' ?>">
                <?= (int) $totalPending > 0 ? 'Perlu Tindakan' : 'Bersih' ?>
            </span>
        </div>
        <div class="kpi-val"><?= esc($totalPending) ?></div>
        <div class="kpi-foot"><span>Menunggu persetujuan</span></div>
    </div>

    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Voucher Diterbitkan</span>
            <span class="badge">Aktif</span>
        </div>
        <div class="kpi-val"><?= esc($totalSelesai) ?></div>
        <div class="kpi-foot"><span>API key aktif milik pelanggan</span></div>
    </div>
</section>

<div class="filter-pills" role="navigation" aria-label="Filter status pesanan">
    <a class="filter-pill <?= $statusFilter === '' ? 'active' : '' ?>" href="<?= site_url('admin/pesanan') ?>">Semua</a>
    <a class="filter-pill <?= $statusFilter === 'pending' ? 'active' : '' ?>" href="<?= site_url('admin/pesanan?status=pending') ?>">Pending</a>
    <a class="filter-pill <?= $statusFilter === 'selesai' ? 'active' : '' ?>" href="<?= site_url('admin/pesanan?status=selesai') ?>">Selesai</a>
    <a class="filter-pill <?= $statusFilter === 'batal' ? 'active' : '' ?>" href="<?= site_url('admin/pesanan?status=batal') ?>">Batal</a>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Pelanggan</th>
                <th>Paket Token</th>
                <th>Qty &amp; Total</th>
                <th>Status</th>
                <th>Tindakan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="6" class="empty-state">Tidak ada pesanan pada filter status ini.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td>
                            <span class="badge-code"><?= esc($o['kode_invoice']) ?></span>
                            <span class="cell-sub cell-mono"><?= esc(date('d M Y, H:i', strtotime((string) $o['created_at']))) ?></span>
                        </td>
                        <td>
                            <span class="cell-title"><?= esc($o['nama_user']) ?></span>
                            <span class="cell-sub"><?= esc($o['email_user']) ?></span>
                        </td>
                        <td>
                            <span class="cell-title"><?= esc($o['nama_paket']) ?></span>
                            <span class="cell-sub"><?= esc($o['kode_token']) ?> &middot; <?= esc($o['provider']) ?></span>
                            <?php if (! empty($o['catatan'])): ?>
                                <span class="cell-sub">Catatan: <?= esc($o['catatan']) ?></span>
                            <?php endif ?>
                        </td>
                        <td>
                            <span class="cell-price">Rp <?= number_format($o['total_harga'], 0, ',', '.') ?></span>
                            <span class="cell-sub cell-mono"><?= esc($o['jumlah']) ?>x @ Rp <?= number_format($o['harga_satuan'], 0, ',', '.') ?></span>
                        </td>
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
                            <div class="cell-actions">
                                <a class="btn btn-secondary btn-sm"
                                   href="<?= site_url('pesanan/' . $o['id'] . '/invoice') ?>"
                                   target="_blank" rel="noopener">Invoice</a>
                                <?php if ($o['status'] !== 'selesai'): ?>
                                    <form action="<?= site_url('admin/pesanan/' . $o['id'] . '/status') ?>" method="post" style="display:inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit" class="btn btn-primary btn-sm">Setujui</button>
                                    </form>
                                <?php endif ?>
                                <?php if ($o['status'] !== 'batal'): ?>
                                    <form action="<?= site_url('admin/pesanan/' . $o['id'] . '/status') ?>" method="post" style="display:inline"
                                          onsubmit="return confirm('Batalkan pesanan ini dan kembalikan stok lisensi?')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="status" value="batal">
                                        <button type="submit" class="btn btn-danger btn-sm">Batalkan</button>
                                    </form>
                                <?php endif ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>

<?php helper('inventory'); ?>
<section class="page-heading"><div><h2>Halo, <?= esc(explode(' ', trim((string) session()->get('user_name')))[0] ?? 'Pengguna') ?> 👋</h2><p>Berikut ringkasan keadaan gudang dan aktivitas terbaru.</p></div><span class="small-note">Diperbarui <?= esc(date('d/m/Y H:i')) ?></span></section>
<section class="stat-grid">
    <article class="stat-card"><div class="stat-head">Barang aktif <span class="stat-symbol">□</span></div><strong><?= number_format($stats['products']) ?></strong><small>jenis barang dalam katalog</small></article>
    <article class="stat-card"><div class="stat-head">Kategori <span class="stat-symbol">▤</span></div><strong><?= number_format($stats['categories']) ?></strong><small>kategori aktif</small></article>
    <article class="stat-card"><div class="stat-head">Total stok tercatat <span class="stat-symbol">▥</span></div><strong><?= number_format($stats['stock']) ?></strong><small>pasang atau unit barang</small></article>
    <article class="stat-card <?= $stats['low_stock'] > 0 ? 'warning' : '' ?>"><div class="stat-head">Stok menipis <span class="stat-symbol">!</span></div><strong><?= number_format($stats['low_stock']) ?></strong><small>barang di bawah batas minimum</small></article>
    <article class="stat-card <?= $stats['loans'] > 0 ? 'warning' : '' ?>"><div class="stat-head">Belum dikembalikan <span class="stat-symbol">↗</span></div><strong><?= number_format($stats['loans']) ?></strong><small>peminjaman masih berlangsung</small></article>
    <article class="stat-card <?= $stats['adjustments'] > 0 ? 'warning' : '' ?>"><div class="stat-head">Perlu ditinjau <span class="stat-symbol">✓</span></div><strong><?= number_format($stats['adjustments']) ?></strong><small>pengajuan pemeriksaan stok</small></article>
</section>

<?php if ($managerView): ?>
<section class="panel manager-activity">
    <div class="panel-header"><div><h3><?= session()->get('role') === 'owner' ? 'Grafik pergerakan stok bulan ini' : 'Pergerakan stok bulan ini' ?></h3><p>Jumlah unit per jenis aktivitas sejak awal bulan.</p></div><a class="button button-secondary button-small" href="<?= site_url('app/reports') ?>">Buka laporan →</a></div>
    <?php if (session()->get('role') === 'owner'): ?>
        <?php $maxActivity = max(1, ...array_map(static fn ($activity): int => (int) $activity['quantity'], $monthlyActivity ?: [['quantity' => 0]])); ?>
        <div class="owner-bar-chart" role="img" aria-label="Grafik jumlah unit per jenis aktivitas stok bulan ini">
            <?php if ($monthlyActivity === []): ?><p class="empty-state">Belum ada pergerakan stok bulan ini.</p><?php endif ?>
            <?php foreach ($monthlyActivity as $activity): $quantity = (int) $activity['quantity']; $width = max(2, (int) round($quantity / $maxActivity * 100)); ?>
                <div class="owner-bar-row"><span class="owner-bar-label"><?= esc(movement_label($activity['type'])) ?></span><span class="owner-bar-track"><span class="owner-bar-fill" style="width: <?= $width ?>%"></span></span><strong class="owner-bar-value"><?= number_format($quantity) ?></strong></div>
            <?php endforeach ?>
        </div>
    <?php else: ?>
        <div class="activity-summary">
            <?php if ($monthlyActivity === []): ?><p class="empty-state">Belum ada pergerakan stok bulan ini.</p><?php endif ?>
            <?php foreach ($monthlyActivity as $activity): ?><div class="activity-summary-item"><span><?= esc(movement_label($activity['type'])) ?></span><strong><?= number_format((int) $activity['quantity']) ?></strong></div><?php endforeach ?>
        </div>
    <?php endif ?>
</section>
<?php endif ?>

<section class="dashboard-grid">
    <article class="panel"><div class="panel-header"><div><h3>Aktivitas stok terbaru</h3><p>Perubahan terakhir yang tercatat di gudang.</p></div><a href="<?= site_url('app/stock') ?>" class="button button-quiet button-small">Lihat semua →</a></div>
        <div class="table-wrap"><table class="data-table"><thead><tr><th>Aktivitas</th><th>Barang</th><th>Perubahan</th><th>Pengguna</th><th>Waktu</th></tr></thead><tbody>
        <?php if ($recent === []): ?><tr><td colspan="5" class="empty-state">Belum ada aktivitas stok.</td></tr><?php endif ?>
        <?php foreach ($recent as $movement): ?><tr><td><span class="badge badge-blue"><?= esc(movement_label($movement['type'])) ?></span></td><td><strong><?= esc($movement['product_name']) ?></strong><span class="subline"><?= esc($movement['code']) ?></span></td><td><?= (int) $movement['stock_delta'] > 0 ? '+' : '' ?><?= number_format((int) $movement['stock_delta']) ?> <span class="subline"><?= number_format((int) $movement['stock_before']) ?> → <?= number_format((int) $movement['stock_after']) ?></span></td><td><?= esc($movement['user_name']) ?></td><td><?= esc(date_id($movement['created_at'], true)) ?></td></tr><?php endforeach ?>
        </tbody></table></div>
    </article>
    <article class="panel"><div class="panel-header"><div><h3>Perlu perhatian</h3><p>Barang yang menyentuh atau melewati stok minimum.</p></div><a href="<?= site_url('app/products') ?>" class="button button-quiet button-small">Daftar barang →</a></div>
        <div class="panel-body">
            <?php if ($lowStockItems === []): ?><div class="empty-state">Semua barang aktif memiliki stok yang cukup.</div><?php else: ?>
                <?php foreach ($lowStockItems as $item): ?><div class="low-stock-row"><div><strong><?= esc($item['name']) ?></strong><small><?= esc($item['code']) ?> · minimum <?= number_format((int) $item['minimum_stock']) ?></small></div><span class="badge <?= (int) $item['stock'] === 0 ? 'badge-danger' : 'badge-warning' ?>"><?= number_format((int) $item['stock']) ?> tersisa</span></div><?php endforeach ?>
            <?php endif ?>
            <div class="quick-links quick-links-spaced"><a class="quick-link" href="<?= site_url('app/stock/new') ?>">＋ Catat stok</a><a class="quick-link" href="<?= site_url('app/adjustments/new') ?>">▣ Periksa stok fisik</a></div>
        </div>
    </article>
</section>

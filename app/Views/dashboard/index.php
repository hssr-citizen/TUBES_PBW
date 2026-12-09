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
    <div class="panel-header"><div><h3>Grafik pergerakan stok bulan ini</h3><p>Jumlah unit menurut jenis aktivitas sejak awal bulan.</p></div><a class="button button-secondary button-small" href="<?= site_url('app/reports') ?>">Buka laporan →</a></div>
    <?php if ($monthlyActivity === []): ?>
        <p class="empty-state stock-chart-empty">Belum ada pergerakan stok bulan ini.</p>
    <?php else: ?>
        <?php $maxActivity = max(1, ...array_map(static fn ($activity): int => (int) $activity['quantity'], $monthlyActivity)); $columnCount = count($monthlyActivity); ?>
        <div class="stock-chart-scroll">
            <div class="stock-chart" role="img" aria-label="Grafik kolom jumlah unit per jenis aktivitas stok bulan ini" style="--bar-count: <?= $columnCount ?>; min-width: <?= 54 + ($columnCount * 72) ?>px">
                <div class="stock-chart-y-axis" aria-hidden="true">
                    <?php for ($tick = 4; $tick >= 0; $tick--): ?><span><?= number_format((int) round($maxActivity * $tick / 4)) ?></span><?php endfor ?>
                </div>
                <div class="stock-chart-main">
                    <div class="stock-chart-plot">
                        <?php foreach ($monthlyActivity as $activity): $quantity = (int) $activity['quantity']; $height = max(2, (int) round($quantity / $maxActivity * 100)); $label = movement_label($activity['type']); ?>
                            <div class="stock-chart-column" title="<?= esc($label . ': ' . number_format($quantity) . ' unit', 'attr') ?>">
                                <span class="stock-chart-value" style="--bar-height: <?= $height ?>%"><?= number_format($quantity) ?></span>
                                <span class="stock-chart-bar" style="height: <?= $height ?>%"></span>
                            </div>
                        <?php endforeach ?>
                    </div>
                    <div class="stock-chart-labels" aria-hidden="true">
                        <?php foreach ($monthlyActivity as $activity): ?><span><?= esc(movement_label($activity['type'])) ?></span><?php endforeach ?>
                    </div>
                </div>
            </div>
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
            <div class="quick-links quick-links-spaced">
                <a class="quick-link" href="<?= site_url('app/stock/new') ?>"><?= session()->get('role') === 'staff' ? '＋ Ajukan perubahan stok' : '＋ Catat stok' ?></a>
                <a class="quick-link" href="<?= site_url('app/adjustments/new') ?>">▣ Periksa stok fisik</a>
            </div>
        </div>
    </article>
</section>

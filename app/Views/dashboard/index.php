<?php helper('inventory'); ?>
<section class="page-heading"><div><h2>Halo, <?= esc(explode(' ', trim((string) session()->get('user_name')))[0] ?? 'Pengguna') ?> 👋</h2><p>Berikut ringkasan keadaan gudang dan aktivitas terbaru.</p></div><span class="small-note">Diperbarui <?= esc(date('d/m/Y H:i')) ?></span></section>
<section class="stat-grid">
    <article class="stat-card"><div class="stat-head">Barang aktif <span class="stat-symbol">▣</span></div><strong><?= number_format($stats['products']) ?></strong><small>jenis barang dalam katalog</small></article>
    <article class="stat-card"><div class="stat-head">Kategori <span class="stat-symbol">▤</span></div><strong><?= number_format($stats['categories']) ?></strong><small>kategori aktif</small></article>
    <article class="stat-card"><div class="stat-head">Total stok tercatat <span class="stat-symbol">▥</span></div><strong><?= number_format($stats['stock']) ?></strong><small>pasang atau unit barang</small></article>
    <article class="stat-card <?= $stats['low_stock'] > 0 ? 'warning' : '' ?>"><div class="stat-head">Stok menipis <span class="stat-symbol">!</span></div><strong><?= number_format($stats['low_stock']) ?></strong><small>barang di bawah batas minimum</small></article>
    <article class="stat-card <?= $stats['loans'] > 0 ? 'warning' : '' ?>"><div class="stat-head">Belum dikembalikan <span class="stat-symbol">↗</span></div><strong><?= number_format($stats['loans']) ?></strong><small>peminjaman masih berlangsung</small></article>
    <article class="stat-card <?= $stats['adjustments'] > 0 ? 'warning' : '' ?>"><div class="stat-head">Perlu ditinjau <span class="stat-symbol">✓</span></div><strong><?= number_format($stats['adjustments']) ?></strong><small>pengajuan pemeriksaan stok</small></article>
</section>

<?php if ($managerView): ?>
<section class="stat-grid" style="grid-template-columns:repeat(3,minmax(0,1fr))">
    <article class="stat-card"><div class="stat-head">Penjualan bulan ini <span class="stat-symbol">Rp</span></div><strong><?= rupiah($salesStats['revenue']) ?></strong><small>nilai penjualan tercatat</small></article>
    <article class="stat-card"><div class="stat-head">Barang terjual bulan ini <span class="stat-symbol">◉</span></div><strong><?= number_format($salesStats['units']) ?></strong><small>pasang atau unit</small></article>
    <article class="stat-card"><div class="stat-head">Kategori terlaris bulan ini <span class="stat-symbol">↗</span></div><strong style="font-size:18px"><?= esc($salesStats['top_category']) ?></strong><small>berdasarkan nilai penjualan</small></article>
</section>
<section class="panel" style="margin-bottom:16px">
    <div class="panel-header"><div><h3>Tren penjualan dan perkiraan</h3><p>Nilai bulanan selama 6 bulan terakhir dan perkiraan 3 bulan ke depan.</p></div><a class="button button-secondary button-small" href="<?= site_url('app/reports') ?>">Buka laporan →</a></div>
    <div class="chart-wrap tall"><canvas data-chart-type="line" data-chart="<?= esc(json_encode(['labels' => $chartData['labels'], 'actual' => $chartData['actual'], 'forecast' => $chartData['forecast']], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP), 'attr') ?>" aria-label="Grafik tren penjualan dan perkiraan" role="img"></canvas></div>
    <div class="chart-legend"><span><i class="legend-dot legend-actual"></i>Penjualan tercatat</span><?php if ($chartData['forecastAvailable']): ?><span><i class="legend-dot legend-forecast"></i>Perkiraan</span><?php endif ?><span class="small-note">Perkiraan memakai rata-rata 3 bulan terakhir.</span></div>
    <?php if (! $chartData['forecastAvailable']): ?><div class="report-note" style="margin:0 18px 16px">Belum ada data penjualan selama 3 bulan berbeda. Perkiraan akan muncul setelah data mencukupi.</div><?php endif ?>
</section>
<?php endif ?>

<section class="dashboard-grid">
    <article class="panel"><div class="panel-header"><div><h3>Aktivitas stok terbaru</h3><p>Perubahan terakhir yang tercatat di gudang.</p></div><a href="<?= site_url('app/stock') ?>" class="button button-quiet button-small">Lihat semua →</a></div>
        <div class="table-wrap"><table class="data-table"><thead><tr><th>Aktivitas</th><th>Barang</th><th>Perubahan</th><th>Pengguna</th><th>Waktu</th></tr></thead><tbody>
        <?php if ($recent === []): ?><tr><td colspan="5" class="empty-state">Belum ada aktivitas stok.</td></tr><?php endif ?>
        <?php foreach ($recent as $movement): ?><tr><td><span class="badge badge-blue"><?= esc(movement_label($movement['type'])) ?></span></td><td><strong><?= esc($movement['product_name']) ?></strong><span class="subline"><?= esc($movement['code']) ?></span></td><td><?= $movement['stock_delta'] > 0 ? '+' : '' ?><?= number_format((int) $movement['stock_delta']) ?> <span class="subline"><?= number_format((int) $movement['stock_before']) ?> → <?= number_format((int) $movement['stock_after']) ?></span></td><td><?= esc($movement['user_name']) ?></td><td><?= esc(date_id($movement['created_at'], true)) ?></td></tr><?php endforeach ?>
        </tbody></table></div>
    </article>
    <article class="panel"><div class="panel-header"><div><h3>Perlu perhatian</h3><p>Barang yang menyentuh atau melewati stok minimum.</p></div><a href="<?= site_url('app/products') ?>" class="button button-quiet button-small">Daftar barang →</a></div>
        <div class="panel-body">
            <?php if ($lowStockItems === []): ?><div class="empty-state">Semua barang aktif memiliki stok yang cukup.</div><?php else: ?>
                <?php foreach ($lowStockItems as $item): ?><div class="low-stock-row"><div><strong><?= esc($item['name']) ?></strong><small><?= esc($item['code']) ?> · minimum <?= number_format((int) $item['minimum_stock']) ?></small></div><span class="badge <?= (int) $item['stock'] === 0 ? 'badge-danger' : 'badge-warning' ?>"><?= number_format((int) $item['stock']) ?> tersisa</span></div><?php endforeach ?>
            <?php endif ?>
            <div class="quick-links" style="margin-top:15px"><a class="quick-link" href="<?= site_url('app/stock/new') ?>">＋ Catat stok</a><a class="quick-link" href="<?= site_url('app/adjustments/new') ?>">▣ Periksa stok fisik</a><a class="quick-link" href="<?= site_url('app/sales/new') ?>">◉ Catat penjualan</a></div>
        </div>
    </article>
</section>

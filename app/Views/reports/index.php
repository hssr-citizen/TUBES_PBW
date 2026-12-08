<section class="report-head"><div><span class="eyebrow">LAPORAN INVENTARIS</span><h2>Aktivitas stok</h2><p>Periode laporan: <?= esc(date_id($from)) ?> sampai <?= esc(date_id($to)) ?></p></div><div class="report-actions"><button class="button button-secondary" type="button" data-print-page>Cetak / simpan PDF</button></div></section>
<form class="filters report-filter" method="get" action="<?= site_url('app/reports') ?>">
    <label>Rentang<select id="report-period" name="period"><option value="month" <?= $period === 'month' ? 'selected' : '' ?>>Bulan ini</option><option value="3" <?= $period === '3' ? 'selected' : '' ?>>3 bulan terakhir</option><option value="6" <?= $period === '6' ? 'selected' : '' ?>>6 bulan terakhir</option><option value="custom" <?= $period === 'custom' ? 'selected' : '' ?>>Pilih tanggal</option></select></label>
    <label>Dari tanggal<input type="date" name="from" value="<?= esc($from) ?>" data-custom-date></label>
    <label>Sampai tanggal<input type="date" name="to" value="<?= esc($to) ?>" data-custom-date></label>
    <div class="filter-actions"><button class="button button-primary" type="submit">Terapkan</button></div>
</form>
<section class="stat-grid report-stat-grid">
    <article class="stat-card"><div class="stat-head">Jumlah aktivitas <span class="stat-symbol">↻</span></div><strong><?= number_format($totalActivities) ?></strong><small>pergerakan stok tercatat</small></article>
    <article class="stat-card"><div class="stat-head">Unit tercatat <span class="stat-symbol">□</span></div><strong><?= number_format($totalUnits) ?></strong><small>jumlah unit pada aktivitas</small></article>
    <article class="stat-card"><div class="stat-head">Jenis aktivitas <span class="stat-symbol">≡</span></div><strong><?= number_format(count($activities)) ?></strong><small>kategori pergerakan stok</small></article>
</section>
<section class="panel"><div class="panel-header"><div><h3>Rincian aktivitas</h3><p>Ringkasan berdasarkan jenis pergerakan stok.</p></div></div>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Jenis aktivitas</th><th class="text-right">Jumlah aktivitas</th><th class="text-right">Jumlah unit</th></tr></thead><tbody>
        <?php if ($activities === []): ?><tr><td colspan="3" class="empty-state">Belum ada aktivitas pada periode ini.</td></tr><?php endif ?>
        <?php foreach ($activities as $activity): ?><tr><td><span class="badge badge-blue"><?= esc($activity['label']) ?></span></td><td class="text-right"><?= number_format($activity['activity_count']) ?></td><td class="text-right"><strong><?= number_format($activity['quantity']) ?></strong></td></tr><?php endforeach ?>
        <?php if ($activities !== []): ?><tr><td><strong>Total</strong></td><td class="text-right"><strong><?= number_format($totalActivities) ?></strong></td><td class="text-right"><strong><?= number_format($totalUnits) ?></strong></td></tr><?php endif ?>
    </tbody></table></div>
</section>

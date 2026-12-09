<section class="page-heading">
    <div><h2>Daftar barang</h2><p>Informasi ukuran dan jumlah stok aktif di gudang.</p></div>
    <?php if ($canManage): ?><div class="page-heading-actions">
        <a class="button button-primary" href="<?= site_url('app/products/new') ?>">+ Tambah barang</a>
    </div><?php endif ?>
</section>
<form class="filters" method="get" action="<?= site_url('app/products') ?>">
    <label>Cari barang<input type="search" name="q" value="<?= esc($filters['q']) ?>" placeholder="Kode, nama, atau merek"></label>
    <label>Kategori<select name="category"><option value="">Semua kategori</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= (string) $filters['category'] === (string) $category['id'] ? 'selected' : '' ?>><?= esc($category['name']) ?></option><?php endforeach ?></select></label>
    <label>Status<select name="status"><option value="">Semua status</option><option value="active" <?= $filters['status'] === 'active' ? 'selected' : '' ?>>Aktif</option><option value="inactive" <?= $filters['status'] === 'inactive' ? 'selected' : '' ?>>Nonaktif</option></select></label>
    <div class="filter-actions"><button class="button button-primary" type="submit">Terapkan</button><a class="button button-secondary" href="<?= site_url('app/products') ?>">Atur ulang</a></div>
</form>
<section class="product-grid" aria-label="Katalog barang">
    <?php if ($products === []): ?><div class="empty-state product-empty">Barang tidak ditemukan. Ubah pencarian<?= $canManage ? ' atau tambahkan barang baru' : '' ?>.</div><?php endif ?>
    <?php foreach ($products as $product): ?>
        <?php
            $hasHistory = (int) $product['movement_count'] + (int) $product['loan_count'] + (int) $product['adjustment_count'] > 0;
            $image = $driveImages[strtolower(trim((string) $product['name']))] ?? null;
            $imageAlt = $image && $image['match'] === 'closest'
                ? 'Foto model sejenis: ' . $image['sourceName']
                : 'Foto ' . $product['name'];
        ?>
        <article class="product-card">
            <div class="product-card-image">
                <?php if ($image): ?>
                    <img src="<?= esc($image['url'], 'attr') ?>" alt="<?= esc($imageAlt) ?>" title="<?= esc($imageAlt, 'attr') ?>" loading="lazy">
                <?php else: ?>
                    <div class="product-image-missing" role="img" aria-label="Gambar produk belum ditautkan"></div>
                <?php endif ?>
                <span class="badge <?= $product['is_active'] ? 'badge-success' : 'badge-neutral' ?> product-status"><?= $product['is_active'] ? 'Aktif' : 'Nonaktif' ?></span>
            </div>
            <div class="product-card-body">
                <h3><?= esc($product['name']) ?></h3>
                <p class="product-card-brand"><?= esc($product['brand'] ?: $product['category_name']) ?></p>
                <div class="product-card-meta">
                    <span><small>Kode</small><strong><?= esc($product['code']) ?></strong></span>
                    <span><small>Ukuran</small><strong><?= esc($product['size']) ?></strong></span>
                    <span><small>Kategori</small><strong><?= esc($product['category_name']) ?></strong></span>
                </div>
                <div class="product-stock-line">
                    <div><small>Stok tercatat</small><strong><?= number_format((int) $product['stock']) ?> <?= esc($product['unit']) ?></strong></div>
                    <div><small>Batas minimum</small><strong><?= number_format((int) $product['minimum_stock']) ?></strong></div>
                </div>
                <?php if ($canManage): ?><div class="action-row product-card-actions">
                    <a class="button button-secondary button-small" href="<?= site_url('app/products/' . $product['id'] . '/edit') ?>">Ubah</a>
                    <form method="post" action="<?= site_url('app/products/' . $product['id'] . '/status') ?>"><?= csrf_field() ?><button class="button button-small <?= $product['is_active'] ? 'button-danger' : 'button-secondary' ?>" type="submit"><?= $product['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?></button></form>
                    <form method="post" action="<?= site_url('app/products/' . $product['id'] . '/delete') ?>" data-confirm="Hapus barang ini? Barang yang masih memiliki stok atau riwayat transaksi tidak dapat dihapus."><?= csrf_field() ?><button class="button button-danger button-small" type="submit">Hapus</button></form>
                </div><?php endif ?>
            </div>
        </article>
    <?php endforeach ?>
</section>

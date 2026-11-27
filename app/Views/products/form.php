<?php $isEdit = is_array($product); ?>
<section class="page-heading"><div><h2><?= $isEdit ? 'Ubah informasi barang' : 'Barang baru' ?></h2><p>Jumlah stok diubah melalui pencatatan barang masuk, keluar, penjualan, peminjaman, atau penyesuaian.</p></div></section>
<form class="form-card" method="post" action="<?= $isEdit ? site_url('app/products/' . $product['id']) : site_url('app/products') ?>">
    <?= csrf_field() ?>
    <div class="form-grid">
        <label>Kode barang<input name="code" maxlength="40" value="<?= esc(old('code', $product['code'] ?? '')) ?>" required placeholder="Contoh: RUN-001"></label>
        <label>Nama barang<input name="name" maxlength="150" value="<?= esc(old('name', $product['name'] ?? '')) ?>" required placeholder="Contoh: Sepatu lari ringan"></label>
        <label>Kategori<select name="category_id" required><option value="">Pilih kategori</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= (string) old('category_id', $product['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= esc($category['name']) ?><?= ! $category['is_active'] ? ' (nonaktif)' : '' ?></option><?php endforeach ?></select></label>
        <label>Merek<input name="brand" maxlength="80" value="<?= esc(old('brand', $product['brand'] ?? '')) ?>" placeholder="Contoh: Northline"></label>
        <label>Jenis sepatu<input name="shoe_type" maxlength="80" value="<?= esc(old('shoe_type', $product['shoe_type'] ?? '')) ?>" placeholder="Contoh: Lari, kasual, sekolah"></label>
        <label>Ukuran<input name="size" maxlength="20" value="<?= esc(old('size', $product['size'] ?? '')) ?>" required placeholder="Contoh: 39"></label>
        <label>Satuan<input name="unit" maxlength="30" value="<?= esc(old('unit', $product['unit'] ?? 'pasang')) ?>" required placeholder="pasang"></label>
        <label>Batas stok minimum<input type="number" min="0" name="minimum_stock" value="<?= esc(old('minimum_stock', $product['minimum_stock'] ?? '5')) ?>" required></label>
        <label>Harga jual satuan (Rp)<input type="number" min="0" step="0.01" name="selling_price" value="<?= esc(old('selling_price', $product['selling_price'] ?? '')) ?>" required placeholder="Contoh: 450000"></label>
        <?php if ($isEdit): ?><div class="metric-card"><small>Stok tercatat saat ini</small><strong><?= number_format((int) $product['stock']) ?> <?= esc($product['unit']) ?></strong></div><?php endif ?>
        <label class="full">Keterangan <span>Opsional</span><textarea name="description" maxlength="3000" placeholder="Catatan tambahan untuk tim gudang."><?= esc(old('description', $product['description'] ?? '')) ?></textarea></label>
    </div>
    <div class="form-actions"><button class="button button-primary" type="submit">Simpan barang</button><a class="button button-secondary" href="<?= site_url('app/products') ?>">Batal</a></div>
</form>

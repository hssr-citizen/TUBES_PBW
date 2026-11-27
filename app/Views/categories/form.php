<?php $isEdit = is_array($category); ?>
<section class="page-heading"><div><h2><?= $isEdit ? 'Ubah informasi kategori' : 'Kategori baru' ?></h2><p>Nama kategori yang jelas membantu Manajer dan Owner membaca komposisi penjualan.</p></div></section>
<form class="form-card" method="post" action="<?= $isEdit ? site_url('app/categories/' . $category['id']) : site_url('app/categories') ?>">
    <?= csrf_field() ?>
    <div class="form-grid">
        <label>Nama kategori<input name="name" maxlength="100" value="<?= esc(old('name', $category['name'] ?? '')) ?>" required placeholder="Contoh: Sepatu lari"></label>
        <label class="full">Keterangan <span>Opsional</span><textarea name="description" maxlength="3000" placeholder="Jelaskan jenis barang yang masuk ke kategori ini."><?= esc(old('description', $category['description'] ?? '')) ?></textarea></label>
    </div>
    <div class="form-actions"><button class="button button-primary" type="submit">Simpan kategori</button><a class="button button-secondary" href="<?= site_url('app/categories') ?>">Batal</a></div>
</form>

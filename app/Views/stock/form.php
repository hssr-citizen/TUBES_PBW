<section class="page-heading"><div><h2>Catat perubahan stok</h2><p>Pilih jenis aktivitas dan lengkapi rinciannya.</p></div></section>
<p class="form-note"><?php if ($canManage): ?>Perubahan Manager/Owner langsung dicatat.<?php else: ?>Pengajuan Staff akan ditinjau Manager atau Owner. Stok baru berubah setelah disetujui.<?php endif ?> Perpindahan antar lokasi tidak mengubah total stok gudang. Barang keluar akan ditolak bila jumlahnya melebihi stok yang tersedia.</p>
<div class="split-form-grid">
    <form class="mini-form form-stack" method="post" action="<?= site_url('app/stock/inbound') ?>">
        <?= csrf_field() ?><h3>＋ Barang masuk</h3><p>Catat barang yang diterima dari pemasok atau lokasi lain.</p>
        <label>Barang<select name="product_id" required><option value="">Pilih barang</option><?php foreach ($products as $product): ?><option value="<?= (int) $product['id'] ?>"><?= esc($product['code'] . ' · ' . $product['name']) ?> (stok <?= (int) $product['stock'] ?>)</option><?php endforeach ?></select></label>
        <label>Jumlah diterima<input type="number" name="quantity" min="1" step="1" required></label><label>Asal barang <span>Opsional</span><input name="source" maxlength="100" placeholder="Contoh: Pemasok A"></label><label>Catatan <span>Opsional</span><textarea name="note" maxlength="1000"></textarea></label>
        <div class="form-actions"><button class="button button-primary" type="submit"><?= $canManage ? 'Simpan barang masuk' : 'Ajukan barang masuk' ?></button></div>
    </form>
    <form class="mini-form form-stack" method="post" action="<?= site_url('app/stock/outbound') ?>">
        <?= csrf_field() ?><h3>− Barang keluar</h3><p>Catat barang rusak, pemakaian internal, atau pengeluaran lainnya.</p>
        <label>Barang<select name="product_id" required><option value="">Pilih barang</option><?php foreach ($products as $product): ?><option value="<?= (int) $product['id'] ?>"><?= esc($product['code'] . ' · ' . $product['name']) ?> (stok <?= (int) $product['stock'] ?>)</option><?php endforeach ?></select></label>
        <label>Jumlah keluar<input type="number" name="quantity" min="1" step="1" required></label><label>Tujuan barang <span>Opsional</span><input name="destination" maxlength="100" placeholder="Contoh: Barang rusak"></label><label>Catatan <span>Opsional</span><textarea name="note" maxlength="1000"></textarea></label>
        <div class="form-actions"><button class="button button-primary" type="submit"><?= $canManage ? 'Simpan barang keluar' : 'Ajukan barang keluar' ?></button></div>
    </form>
    <form class="mini-form form-stack" method="post" action="<?= site_url('app/stock/transfer') ?>">
        <?= csrf_field() ?><h3>⇄ Pindah lokasi</h3><p>Catat perpindahan rak atau area tanpa mengubah total stok.</p>
        <label>Barang<select name="product_id" required><option value="">Pilih barang</option><?php foreach ($products as $product): ?><option value="<?= (int) $product['id'] ?>"><?= esc($product['code'] . ' · ' . $product['name']) ?></option><?php endforeach ?></select></label>
        <label>Jumlah dipindahkan<input type="number" name="quantity" min="1" step="1" required></label><label>Lokasi asal<input name="source" maxlength="100" required placeholder="Contoh: Rak A1"></label><label>Lokasi tujuan<input name="destination" maxlength="100" required placeholder="Contoh: Rak B2"></label><label>Catatan <span>Opsional</span><textarea name="note" maxlength="1000"></textarea></label>
        <div class="form-actions"><button class="button button-primary" type="submit"><?= $canManage ? 'Simpan perpindahan' : 'Ajukan perpindahan' ?></button></div>
    </form>
</div>

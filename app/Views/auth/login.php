<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Gudang Sepatu</title><link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>"><link rel="stylesheet" href="<?= base_url('assets/css/details.css') ?>">
</head>
<body class="login-page">
<div class="login-wrap">
    <section class="login-intro"><a class="brand brand-light" href="<?= site_url('login') ?>"><span class="brand-mark">GS</span><span><strong>Gudang Sepatu</strong><small>Sistem inventaris</small></span></a><div class="intro-copy"><span class="eyebrow">TERTATA. TERPANTAU. TERPERCAYA.</span><h1>Stok gudang<br>lebih mudah dikelola.</h1><p>Catat pergerakan barang, pantau pinjaman, dan lihat ringkasan penjualan dalam satu tempat.</p></div><div class="login-stats"><div><strong>01</strong><span>Data barang<br>terpusat</span></div><div><strong>02</strong><span>Stok tercatat<br>setiap langkah</span></div><div><strong>03</strong><span>Laporan siap<br>untuk rapat</span></div></div></section>
    <section class="login-panel"><div class="login-card"><span class="eyebrow">SELAMAT DATANG KEMBALI</span><h2>Masuk ke akun Anda</h2><p class="muted">Gunakan email dan kata sandi yang diberikan Owner.</p>
        <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif ?>
        <?php if (session()->getFlashdata('error')): ?><div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>
        <?php $errors = session()->getFlashdata('errors'); if (is_array($errors) && $errors !== []): ?><div class="alert alert-error"><ul><?php foreach ($errors as $message): ?><li><?= esc($message) ?></li><?php endforeach ?></ul></div><?php endif ?>
        <form method="post" action="<?= site_url('login') ?>" class="form-stack">
            <?= csrf_field() ?>
            <label>Email<input type="email" name="email" value="<?= esc(old('email')) ?>" autocomplete="username" required autofocus></label>
            <label>Kata sandi<input type="password" name="password" autocomplete="current-password" required></label>
            <button class="button button-primary button-wide" type="submit">Masuk <span aria-hidden="true">→</span></button>
        </form>
        <details class="demo-access"><summary>Akun contoh untuk demo</summary><p><strong>Kata sandi:</strong> GudangDemo!26</p><ul><li>staff@gudang.local</li><li>manajer@gudang.local</li><li>owner@gudang.local</li></ul></details>
        <p class="login-foot">Akun demo hanya untuk penggunaan lokal. Ganti kata sandi sebelum dipakai di lingkungan nyata.</p>
    </div></section>
</div>
</body>
</html>

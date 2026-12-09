<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Sole Space</title><link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>"><link rel="stylesheet" href="<?= base_url('assets/css/details.css') ?>"><link rel="stylesheet" href="<?= base_url('assets/css/security.css') ?>"><link rel="stylesheet" href="<?= base_url('assets/css/sole-space.css') ?>">
</head>
<body class="login-page">
<div class="login-wrap">
    <section class="login-intro"><a class="brand brand-light" href="<?= site_url('login') ?>"><span class="brand-mark brand-logo-frame"><img src="<?= base_url('assets/images/sole-space-logo.png') ?>" alt=""></span><span><strong>Sole Space</strong><small>Sistem inventaris</small></span></a><div class="intro-copy"><span class="eyebrow">TERTATA. TERPANTAU. TERPERCAYA.</span><h1>Satu tempat<br>untuk urusan gudang.</h1><p>Kelola data sepatu, pantau stok, dan lihat aktivitas terbaru dalam satu ruang.</p></div><div class="login-stats"><div><strong>01</strong><span>Data barang<br>terpusat</span></div><div><strong>02</strong><span>Stok tercatat<br>setiap langkah</span></div><div><strong>03</strong><span>Peminjaman<br>terpantau</span></div></div></section>
    <section class="login-panel"><span class="login-logo-frame"><img src="<?= base_url('assets/images/sole-space-logo.png') ?>" alt="Sole Space"></span><div class="login-card"><span class="eyebrow">AKSES KARYAWAN</span><h2>Masuk ke akun Anda</h2><p class="muted">Gunakan email dan kata sandi pribadi yang diberikan Owner.</p>
        <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif ?>
        <?php if (session()->getFlashdata('error')): ?><div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>
        <?php $errors = session()->getFlashdata('errors'); if (is_array($errors) && $errors !== []): ?><div class="alert alert-error"><ul><?php foreach ($errors as $message): ?><li><?= esc($message) ?></li><?php endforeach ?></ul></div><?php endif ?>
        <form method="post" action="<?= site_url('login') ?>" class="form-stack">
            <?= csrf_field() ?>
            <label>Email<input type="email" name="email" value="<?= esc(old('email')) ?>" maxlength="190" autocomplete="username" required autofocus></label>
            <label>Kata sandi<input type="password" name="password" maxlength="256" autocomplete="current-password" required></label>
            <button class="button button-primary button-wide" type="submit">Masuk <span aria-hidden="true">→</span></button>
        </form>
        <p class="login-foot">Akun bersifat pribadi. Jangan bagikan kata sandi kepada karyawan lain.</p>
    </div></section>
</div>
</body>
</html>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> · Sole Space</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/details.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/security.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/sole-space.css') ?>">
    <?php foreach ($pageStyles ?? [] as $stylesheet): ?><link rel="stylesheet" href="<?= esc(base_url($stylesheet), 'attr') ?>"><?php endforeach ?>
</head>
<body>
<?php $currentPath = trim(uri_string(), '/'); $isActive = static fn (string $prefix): string => ($currentPath === $prefix || ($prefix !== 'app' && str_starts_with($currentPath, $prefix . '/'))) ? ' active' : ''; ?>
<div class="app-shell">
    <aside class="sidebar" id="primary-sidebar">
        <a class="brand" href="<?= site_url('app') ?>"><span class="brand-mark brand-logo-frame"><img src="<?= base_url('assets/images/sole-space-logo.png') ?>" alt=""></span><span class="brand-copy"><strong>Sole Space</strong><small>Sistem inventaris</small></span></a>
        <nav class="main-nav" aria-label="Menu utama">
            <p class="nav-label">MENU UTAMA</p>
            <a href="<?= site_url('app') ?>" class="nav-link<?= $currentPath === 'app' ? ' active' : '' ?>"><span class="nav-icon" aria-hidden="true">⌂</span><span class="nav-link-label">Ringkasan</span></a>
            <a href="<?= site_url('app/products') ?>" class="nav-link<?= $isActive('app/products') ?>"><span class="nav-icon" aria-hidden="true">□</span><span class="nav-link-label">Barang</span></a>
            <a href="<?= site_url('app/categories') ?>" class="nav-link<?= $isActive('app/categories') ?>"><span class="nav-icon" aria-hidden="true">▤</span><span class="nav-link-label">Kategori</span></a>
            <a href="<?= site_url('app/stock') ?>" class="nav-link<?= $isActive('app/stock') ?>"><span class="nav-icon" aria-hidden="true">⇄</span><span class="nav-link-label">Pergerakan stok</span></a>
            <a href="<?= site_url('app/loans') ?>" class="nav-link<?= $isActive('app/loans') ?>"><span class="nav-icon" aria-hidden="true">↗</span><span class="nav-link-label">Peminjaman</span></a>
            <a href="<?= site_url('app/adjustments') ?>" class="nav-link<?= $isActive('app/adjustments') ?>"><span class="nav-icon" aria-hidden="true">✓</span><span class="nav-link-label">Pemeriksaan stok</span><?php if (in_array($currentUser['role'] ?? '', ['manager', 'owner'], true) && (int) $pendingAdjustments > 0): ?><span class="nav-count"><?= (int) $pendingAdjustments ?></span><?php endif ?></a>
            <?php if (in_array($currentUser['role'] ?? '', ['manager', 'owner'], true)): ?>
                <p class="nav-label nav-gap">PENGELOLAAN</p>
                <a href="<?= site_url('app/reports') ?>" class="nav-link<?= $isActive('app/reports') ?>"><span class="nav-icon" aria-hidden="true">▥</span><span class="nav-link-label">Laporan stok</span></a>
            <?php endif ?>
            <?php if (($currentUser['role'] ?? '') === 'owner'): ?>
                <a href="<?= site_url('app/users') ?>" class="nav-link<?= $isActive('app/users') ?>"><span class="nav-icon" aria-hidden="true">♙</span><span class="nav-link-label">Pengguna</span></a>
            <?php endif ?>
        </nav>
        <div class="sidebar-account">
            <div class="sidebar-account-user"><div class="avatar"><?= esc(strtoupper(substr((string) ($currentUser['name'] ?? 'U'), 0, 1))) ?></div><div class="user-copy"><strong><?= esc($currentUser['name'] ?? '') ?></strong><small><?= esc(role_label($currentUser['role'] ?? null)) ?></small></div></div>
            <form method="post" action="<?= site_url('logout') ?>"><?= csrf_field() ?><button class="button sidebar-logout" type="submit"><span class="sidebar-logout-icon" aria-hidden="true">↪</span><span class="sidebar-logout-label">Keluar</span></button></form>
        </div>
        <div class="sidebar-bottom"><span class="side-dot"></span><span>Data gudang tersimpan</span></div>
    </aside>
    <main class="main-area">
        <header class="topbar">
            <div class="topbar-primary">
                <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-controls="primary-sidebar" aria-expanded="true" aria-label="Sembunyikan menu"><span aria-hidden="true">☰</span></button>
                <div><span class="eyebrow">SISTEM INFORMASI INVENTARIS</span><h1><?= esc($title) ?></h1></div>
            </div>
            <span class="topbar-logo-frame"><img src="<?= base_url('assets/images/sole-space-logo.png') ?>" alt="Logo Sole Space"></span>
        </header>
        <div class="page-content">
            <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success" role="status"><?= esc(session()->getFlashdata('success')) ?></div><?php endif ?>
            <?php if (session()->getFlashdata('error')): ?><div class="alert alert-error" role="alert"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>
            <?php $errors = session()->getFlashdata('errors'); if (is_array($errors) && $errors !== []): ?><div class="alert alert-error" role="alert"><strong>Periksa kembali isian berikut:</strong><ul><?php foreach ($errors as $message): ?><li><?= esc($message) ?></li><?php endforeach ?></ul></div><?php endif ?>
            <?= $content ?>
        </div>
        <footer class="footer-note">Sole Space <span>·</span> Data dan aktivitas dapat ditelusuri dari riwayat stok.</footer>
    </main>
</div>
<script src="<?= base_url('assets/js/app.js') ?>" defer></script>
<?php foreach ($pageScripts ?? [] as $script): ?><script src="<?= esc(base_url($script), 'attr') ?>" defer></script><?php endforeach ?>
</body>
</html>

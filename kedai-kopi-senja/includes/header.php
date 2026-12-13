<?php
$user = current_user();
$flashMessage = consume_flash();
$currentPage = (string) ($_GET['page'] ?? 'dashboard');
$navigation = [
 ['page'=>'dashboard','label'=>'Dashboard','icon'=>'◫','roles'=>['owner','admin','kasir']],
 ['page'=>'cashier','label'=>'Kasir Baru','icon'=>'＋','roles'=>['owner','admin','kasir']],
 ['page'=>'menus','label'=>'Menu & Stok','icon'=>'▤','roles'=>['owner','admin']],
 ['page'=>'categories','label'=>'Kategori','icon'=>'▦','roles'=>['owner','admin']],
 ['page'=>'transactions','label'=>'Riwayat Transaksi','icon'=>'▧','roles'=>['owner','admin','kasir']],
 ['page'=>'stock-history','label'=>'Riwayat Stok','icon'=>'↻','roles'=>['owner','admin']],
 ['page'=>'reports','label'=>'Laporan','icon'=>'◷','roles'=>['owner','admin']],
 ['page'=>'users','label'=>'Pengguna','icon'=>'♙','roles'=>['owner','admin']],
 ['page'=>'profile','label'=>'Profil & Keamanan','icon'=>'⚙','roles'=>['owner','admin','kasir']],
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#17221f">
    <title><?= e($pageTitle ?? 'Dashboard') ?> · <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>">
    <script defer src="<?= e(url('assets/app.js')) ?>"></script>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="<?= e(page_url('dashboard')) ?>">
            <span class="brand-mark">S<span>·</span></span>
            <span class="brand-copy"><strong>KOPI SENJA</strong><small>POINT OF SALE</small></span>
        </a>
        <div class="sidebar-label">WORKSPACE</div>
        <nav class="side-nav" aria-label="Navigasi utama">
            <?php foreach ($navigation as $item): ?>
                <?php if (in_array($user['role'], $item['roles'], true)): ?>
                    <a class="nav-link <?= $currentPage === $item['page'] || ($item['page'] === 'menus' && $currentPage === 'menu-form') || ($item['page'] === 'categories' && $currentPage === 'categories') || ($item['page'] === 'transactions' && $currentPage === 'transaction-detail') ? 'active' : '' ?>" href="<?= e(page_url($item['page'])) ?>">
                        <span class="nav-icon" aria-hidden="true"><?= e($item['icon']) ?></span>
                        <span><?= e($item['label']) ?></span>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-bottom">
            <div class="sidebar-note"><span class="note-dot"></span><span>Operasional berjalan</span></div>
            <div class="sidebar-version">SENJA POS · v<?= e(APP_VERSION) ?></div>
        </div>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <button class="icon-button mobile-menu" type="button" data-sidebar-toggle aria-label="Buka navigasi">☰</button>
            <div class="breadcrumb"><span>Workspace</span><span class="crumb-separator">/</span><strong><?= e($pageTitle ?? 'Dashboard') ?></strong></div>
            <div class="topbar-user">
                <div class="user-meta"><strong><?= e($user['nama']) ?></strong><span><?= e(role_label($user['role'])) ?></span></div>
                <div class="avatar"><?= e(mb_strtoupper(mb_substr($user['nama'], 0, 1))) ?></div>
                <form method="post" action="<?= e(url('index.php')) ?>" class="logout-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="logout">
                    <button type="submit" class="icon-button" title="Keluar" aria-label="Keluar">↗</button>
                </form>
            </div>
        </header>

        <div class="page-content">
            <?php if ($flashMessage): ?>
                <div class="alert alert-<?= e($flashMessage['type']) ?>" role="status">
                    <span><?= e($flashMessage['message']) ?></span>
                    <button type="button" class="alert-close" data-dismiss-alert aria-label="Tutup">×</button>
                </div>
            <?php endif; ?>

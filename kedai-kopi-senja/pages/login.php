<?php $flashMessage = consume_flash(); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#17221f">
    <title>Masuk · <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>">
</head>
<body class="login-page">
    <div class="login-visual">
        <div class="login-brand"><span class="brand-mark">S<span>·</span></span><span><strong>KOPI SENJA</strong><small>POINT OF SALE</small></span></div>
        <div class="login-quote"><span class="eyebrow eyebrow-light">DIBUAT UNTUK HARI YANG LEBIH TERATUR</span><h1>Setiap cangkir,<br><em>punya cerita.</em></h1><p>Satu ruang kerja untuk pesanan, persediaan, dan pelayanan yang konsisten.</p></div>
        <div class="login-visual-foot"><span>EST. 2026</span><span>GOOD COFFEE. GOOD SYSTEM.</span></div>
    </div>
    <main class="login-panel">
        <div class="login-form-wrap">
            <span class="eyebrow">SELAMAT DATANG KEMBALI</span>
            <h2>Masuk ke akun</h2>
            <p class="muted">Gunakan akun operasional yang telah diberikan Owner.</p>
            <?php if ($flashMessage): ?><div class="alert alert-<?= e($flashMessage['type']) ?>" role="alert"><?= e($flashMessage['message']) ?></div><?php endif; ?>
            <form method="post" action="<?= e(url('index.php')) ?>" class="form-stack">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="login">
                <label class="field"><span>Username</span><input type="text" name="username" autocomplete="username" placeholder="Masukkan username" required autofocus></label>
                <label class="field"><span>Password</span><input type="password" name="password" autocomplete="current-password" placeholder="Masukkan password" required></label>
                <button type="submit" class="btn btn-primary btn-block">Masuk ke workspace <span>→</span></button>
            </form>
            <div class="login-help"><span class="help-icon">i</span><span>Akses akun dikelola oleh Owner. Hubungi pimpinan jika Anda belum memiliki akun.</span></div>
        </div>
        <div class="login-copyright">© <?= date('Y') ?> Kedai Kopi Senja · Sistem internal</div>
    </main>
</body>
</html>

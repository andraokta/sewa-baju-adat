<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle ?? 'Wastra | Katalog Baju Adat Nusantara'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(assetUrl('assets/css/style.css')); ?>">
</head>
<body>
<a href="#konten-utama" class="skip-link">Lewati ke konten utama</a>

<div class="public-shell">
    <header class="topbar">
        <div class="topbar-inner">
            <a href="index.php?page=beranda" class="topbar-brand">
                <span class="topbar-brand-name">Wastra</span>
                <span class="topbar-brand-sub">Sewa Baju Adat Nusantara</span>
            </a>

            <input type="checkbox" id="public-nav-toggle" class="sr-only pub-toggle-check">
            <label for="public-nav-toggle" class="menu-toggle public-menu-btn">
                Menu
            </label>

            <nav id="public-nav" class="topbar-nav" aria-label="Navigasi pengunjung">
                <a href="index.php?page=beranda" class="topbar-link <?php echo $page === 'beranda' ? 'is-active' : ''; ?>" <?php echo $page === 'beranda' ? 'aria-current="page"' : ''; ?>>
                    Katalog Baju
                </a>

                <?php if (isCustomer()): ?>
                    <a href="index.php?page=pesanan_saya" class="topbar-link <?php echo $page === 'pesanan_saya' ? 'is-active' : ''; ?>" <?php echo $page === 'pesanan_saya' ? 'aria-current="page"' : ''; ?>>
                        Pesanan Saya
                    </a>
                    <span class="topbar-user"><?php echo e($_SESSION['user']['nama_lengkap'] ?? 'Penyewa'); ?></span>
                    <form method="post" action="controller/ctrl_auth.php" style="margin: 0;">
                        <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                        <input type="hidden" name="aksi" value="logout">
                        <button type="submit" class="topbar-btn">Keluar</button>
                    </form>
                <?php elseif (isAdmin()): ?>
                    <a href="index.php?page=dashboard" class="topbar-link">Panel Admin</a>
                    <form method="post" action="controller/ctrl_auth.php" style="margin: 0;">
                        <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                        <input type="hidden" name="aksi" value="logout">
                        <button type="submit" class="topbar-btn">Keluar</button>
                    </form>
                <?php else: ?>
                    <a href="index.php?page=login" class="topbar-link">Masuk</a>
                    <a href="index.php?page=register" class="topbar-cta">Daftar Penyewa</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main id="konten-utama" class="public-main">
        <?php if (!empty($flash)): ?>
            <div class="alert <?php echo $flash['type'] === 'success' ? 'alert-success' : 'alert-error'; ?>" role="status" aria-live="polite">
                <?php echo e($flash['message']); ?>
            </div>
        <?php endif; ?>

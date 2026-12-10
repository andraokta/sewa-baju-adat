<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle ?? 'Wastra | Sistem Informasi Penyewaan Baju Adat'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(assetUrl('assets/css/style.css')); ?>">
</head>
<body>
<a href="#konten-utama" class="skip-link">Lewati ke konten utama</a>

<div class="app-shell">
    <input type="checkbox" id="sidebar-toggle" class="sr-only nav-toggle-check">
    <aside id="app-sidebar" class="sidebar" aria-label="Navigasi utama">
        <div class="brand">
            <a href="index.php?page=dashboard" class="brand-mark">Wastra</a>
            <span class="brand-sub">Penyewaan Baju Adat Nusantara</span>
        </div>

        <nav aria-label="Menu pengelolaan">
            <ul class="nav-list">
                <li>
                    <a href="index.php?page=dashboard" class="nav-link <?php echo $page === 'dashboard' ? 'is-active' : ''; ?>" <?php echo $page === 'dashboard' ? 'aria-current="page"' : ''; ?>>
                        Ringkasan Studio
                    </a>
                </li>
                <li>
                    <a href="index.php?page=katalog" class="nav-link <?php echo $page === 'katalog' ? 'is-active' : ''; ?>" <?php echo $page === 'katalog' ? 'aria-current="page"' : ''; ?>>
                        Katalog Baju Adat
                    </a>
                </li>
                <li>
                    <a href="index.php?page=transaksi" class="nav-link <?php echo $page === 'transaksi' ? 'is-active' : ''; ?>" <?php echo $page === 'transaksi' ? 'aria-current="page"' : ''; ?>>
                        Penyewaan &amp; Pengembalian
                    </a>
                </li>
                <li>
                    <a href="index.php?page=laporan" class="nav-link <?php echo $page === 'laporan' ? 'is-active' : ''; ?>" <?php echo $page === 'laporan' ? 'aria-current="page"' : ''; ?>>
                        Laporan Pendapatan
                    </a>
                </li>
                <li>
                    <a href="index.php?page=beranda" class="nav-link">
                        Lihat Katalog Publik
                    </a>
                </li>
            </ul>
        </nav>

        <div class="sidebar-footer">
            <div class="operator-info">
                <div class="operator-name"><?php echo e($_SESSION['user']['nama_lengkap'] ?? 'Admin'); ?></div>
                <div class="operator-role"><?php echo e($_SESSION['user']['peran'] ?? 'Pengelola'); ?></div>
            </div>
            <form method="post" action="controller/ctrl_auth.php">
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                <input type="hidden" name="aksi" value="logout">
                <button type="submit" class="btn-logout">Keluar dari Panel</button>
            </form>
        </div>
    </aside>

    <label for="sidebar-toggle" id="sidebar-backdrop" class="sidebar-backdrop" aria-hidden="true"></label>

    <div class="main-wrap">
        <header class="mobile-bar">
            <a href="index.php?page=dashboard" class="mobile-brand">Wastra</a>
            <label for="sidebar-toggle" class="menu-toggle">
                Menu
            </label>
        </header>

        <main id="konten-utama" class="main-content">
            <?php if (!empty($flash)): ?>
                <div class="alert <?php echo $flash['type'] === 'success' ? 'alert-success' : 'alert-error'; ?>" role="status" aria-live="polite">
                    <?php echo e($flash['message']); ?>
                </div>
            <?php endif; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle ?? 'Masuk Akun | Wastra'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(assetUrl('assets/css/style.css')); ?>">
</head>
<body>
<main class="login-shell">
    <section class="login-brand-panel" aria-label="Identitas aplikasi">
        <div>
            <span class="brand-sub">Sistem Informasi Penyewaan Baju Adat</span>
            <h1>Wastra</h1>
            <p>Masuk sebagai penyewa untuk memesan busana adat Nusantara secara online dan memantau status sewa, atau masuk sebagai admin untuk mengelola katalog dan transaksi studio.</p>
            <div style="margin-top: 1.25rem;">
                <a href="index.php?page=beranda" class="topbar-btn">Kembali ke Katalog Publik</a>
            </div>
        </div>

        <div class="login-notes">
            <strong>Proyek Akhir Pemrograman Web 2 (PHP MVC)</strong><br>
            Andra Dwi Okta Ramadhan | 231011402927
        </div>
    </section>

    <section class="login-form-panel" aria-label="Formulir masuk">
        <div class="login-box surface surface-elevated">
            <h2>Masuk ke Akun Wastra</h2>
            <p class="surface-note">Satu pintu masuk untuk akun Penyewa (Customer) maupun Pengelola (Admin).</p>

            <?php if (!empty($flash)): ?>
                <div class="alert <?php echo $flash['type'] === 'success' ? 'alert-success' : 'alert-error'; ?>" role="status" aria-live="polite">
                    <?php echo e($flash['message']); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="controller/ctrl_auth.php" class="form-stack" data-loading>
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                <input type="hidden" name="aksi" value="login">
                <?php if (!empty($pesanBajuId)): ?>
                    <input type="hidden" name="pesan_baju_id" value="<?php echo (int) $pesanBajuId; ?>">
                <?php endif; ?>

                <div class="field">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" class="input" autocomplete="username" required placeholder="Masukkan username">
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <input id="password" name="password" type="password" class="input" autocomplete="current-password" required placeholder="Masukkan kata sandi">
                </div>

                <button type="submit" class="btn btn-primary" data-busy-text="Memeriksa akun...">Masuk Sekarang</button>
            </form>

            <p class="surface-note" style="margin-top: 1rem;">
                Belum punya akun penyewa?
                <a href="index.php?page=register<?php echo !empty($pesanBajuId) ? '&amp;pesan=' . (int) $pesanBajuId : ''; ?>" class="text-link">Daftar di sini</a>
            </p>

            <div class="demo-cred">
                <strong>Akun demo lokal:</strong><br>
                Penyewa: <span class="code-chip">nadia</span> / <span class="code-chip">customer123</span><br>
                Admin: <span class="code-chip">admin</span> / <span class="code-chip">admin123</span>
            </div>
        </div>
    </section>
</main>
<script src="<?php echo e(assetUrl('assets/js/app.js')); ?>" defer></script>
</body>
</html>

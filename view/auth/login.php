<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle ?? 'Masuk Panel Admin | Wastra'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main class="login-shell">
    <section class="login-brand-panel" aria-label="Identitas aplikasi">
        <div>
            <span class="brand-sub">Sistem Informasi Penyewaan Baju Adat</span>
            <h1>Wastra</h1>
            <p>Catat koleksi busana adat Nusantara, kelola transaksi sewa dan pengembalian, hitung denda keterlambatan secara otomatis, serta cetak nota dan laporan pendapatan studio.</p>
        </div>

        <div class="login-notes">
            <strong>Proyek Akhir Pemrograman Web 2 (PHP MVC)</strong><br>
            Andra Dwi Okta Ramadhan | 231011402927
        </div>
    </section>

    <section class="login-form-panel" aria-label="Formulir masuk pengelola">
        <div class="login-box surface surface-elevated">
            <h2>Masuk ke Panel Pengelola</h2>
            <p class="surface-note">Gunakan akun pengelola untuk membuka katalog, transaksi, dan laporan.</p>

            <?php if (!empty($flash)): ?>
                <div class="alert <?php echo $flash['type'] === 'success' ? 'alert-success' : 'alert-error'; ?>" role="status" aria-live="polite">
                    <?php echo e($flash['message']); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="controller/ctrl_auth.php" class="form-stack" data-loading>
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                <input type="hidden" name="aksi" value="login">

                <div class="field">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" class="input" autocomplete="username" required value="admin">
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <input id="password" name="password" type="password" class="input" autocomplete="current-password" required placeholder="Masukkan kata sandi">
                </div>

                <button type="submit" class="btn btn-primary" data-busy-text="Memeriksa akun...">Masuk ke Panel</button>
            </form>

            <div class="demo-cred">
                <strong>Akun bawaan (local XAMPP):</strong><br>
                Username: <span class="code-chip">admin</span> &nbsp; Kata sandi: <span class="code-chip">admin123</span>
            </div>
        </div>
    </section>
</main>
<script src="assets/js/app.js" defer></script>
</body>
</html>

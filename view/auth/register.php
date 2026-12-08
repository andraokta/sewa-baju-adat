<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle ?? 'Daftar Penyewa | Wastra'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(assetUrl('assets/css/style.css')); ?>">
</head>
<body>
<main class="login-shell">
    <section class="login-brand-panel" aria-label="Identitas aplikasi">
        <div>
            <span class="brand-sub">Pendaftaran Penyewa</span>
            <h1>Wastra</h1>
            <p>Buat akun penyewa satu kali agar data kontak dan identitas Anda langsung terisi saat memesan baju adat, dan pantau status pesanan kapan saja.</p>
            <div style="margin-top: 1.25rem;">
                <a href="index.php?page=beranda" class="topbar-btn">Kembali ke Katalog Publik</a>
            </div>
        </div>

        <div class="login-notes">
            <strong>Proyek Akhir Pemrograman Web 2 (PHP MVC)</strong><br>
            Andra Dwi Okta Ramadhan | 231011402927
        </div>
    </section>

    <section class="login-form-panel" aria-label="Formulir pendaftaran penyewa">
        <div class="login-box login-box--wide surface surface-elevated">
            <h2>Daftar Akun Penyewa</h2>
            <p class="surface-note">Isi data diri Anda untuk mulai memesan baju adat secara online.</p>

            <?php if (!empty($flash)): ?>
                <div class="alert <?php echo $flash['type'] === 'success' ? 'alert-success' : 'alert-error'; ?>" role="status" aria-live="polite">
                    <?php echo e($flash['message']); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="controller/ctrl_auth.php" class="form-stack" data-loading>
                <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                <input type="hidden" name="aksi" value="register">
                <?php if (!empty($pesanBajuId)): ?>
                    <input type="hidden" name="pesan_baju_id" value="<?php echo (int) $pesanBajuId; ?>">
                <?php endif; ?>

                <div class="form-row-2">
                    <div class="field">
                        <label for="reg-nama">Nama Lengkap</label>
                        <input id="reg-nama" name="nama_lengkap" type="text" class="input" required placeholder="Nama sesuai identitas">
                    </div>
                    <div class="field">
                        <label for="reg-user">Username</label>
                        <input id="reg-user" name="username" type="text" class="input" required autocomplete="username" placeholder="Huruf kecil, tanpa spasi">
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="field">
                        <label for="reg-hp">No. WhatsApp</label>
                        <input id="reg-hp" name="no_hp" type="tel" class="input" required placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="field">
                        <label for="reg-ktp">No. KTP / SIM / KTM</label>
                        <input id="reg-ktp" name="no_identitas" type="text" class="input" required placeholder="Nomor identitas jaminan">
                    </div>
                </div>

                <div class="field">
                    <label for="reg-alamat">Alamat Domisili</label>
                    <input id="reg-alamat" name="alamat" type="text" class="input" placeholder="Kelurahan, Kecamatan, Kota">
                </div>

                <div class="form-row-2">
                    <div class="field">
                        <label for="reg-pass">Kata Sandi</label>
                        <input id="reg-pass" name="password" type="password" class="input" required minlength="6" autocomplete="new-password" placeholder="Minimal 6 karakter">
                    </div>
                    <div class="field">
                        <label for="reg-pass2">Ulangi Kata Sandi</label>
                        <input id="reg-pass2" name="password_confirm" type="password" class="input" required minlength="6" autocomplete="new-password" placeholder="Ketik ulang kata sandi">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" data-busy-text="Mendaftarkan akun...">Buat Akun Penyewa</button>
            </form>

            <p class="surface-note" style="margin-top: 1rem;">
                Sudah punya akun?
                <a href="index.php?page=login<?php echo !empty($pesanBajuId) ? '&amp;pesan=' . (int) $pesanBajuId : ''; ?>" class="text-link">Masuk di sini</a>
            </p>
        </div>
    </section>
</main>
<script src="<?php echo e(assetUrl('assets/js/app.js')); ?>" defer></script>
</body>
</html>

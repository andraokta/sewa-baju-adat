<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

$db_host = getenv('DB_HOST') ?: 'localhost';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$db_name = getenv('DB_NAME') ?: 'db_sewa_baju_adat';

mysqli_report(MYSQLI_REPORT_OFF);
$con = @mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$con) {
    $db_error_message = mysqli_connect_error();
    http_response_code(503);
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Gangguan Koneksi Database | Wastra</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body class="page-error">
        <main class="error-card">
            <h1>Koneksi Database Gagal</h1>
            <p>Aplikasi belum dapat terhubung ke database <strong><?php echo htmlspecialchars($db_name, ENT_QUOTES, 'UTF-8'); ?></strong>. Pastikan MySQL di XAMPP aktif dan file SQL sudah diimpor.</p>
            <p class="error-detail"><?php echo htmlspecialchars($db_error_message, ENT_QUOTES, 'UTF-8'); ?></p>
            <a href="index.php" class="btn btn-primary">Coba Muat Ulang</a>
        </main>
    </body>
    </html>
    <?php
    exit;
}

mysqli_set_charset($con, 'utf8mb4');

function e($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function formatRupiah($angka): string {
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}

function formatTanggalIndo(?string $tanggal): string {
    if (!$tanggal) {
        return '-';
    }
    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
    ];
    $ts = strtotime($tanggal);
    if ($ts === false) {
        return $tanggal;
    }
    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

function getCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool {
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlash(): ?array {
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function isLoggedIn(): bool {
    return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
}

function isAdmin(): bool {
    return isLoggedIn() && (($_SESSION['user']['peran'] ?? '') === 'Admin');
}

function isCustomer(): bool {
    return isLoggedIn() && (($_SESSION['user']['peran'] ?? '') === 'Customer');
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        setFlash('error', 'Silakan masuk terlebih dahulu untuk melanjutkan.');
        header('Location: index.php?page=login');
        exit;
    }
}

function requireAdmin(): void {
    if (!isLoggedIn()) {
        setFlash('error', 'Silakan masuk dengan akun Admin untuk mengakses panel pengelolaan.');
        header('Location: index.php?page=login');
        exit;
    }
    if (!isAdmin()) {
        setFlash('error', 'Halaman ini khusus untuk pengelola (Admin).');
        header('Location: index.php?page=beranda');
        exit;
    }
}

function requireCustomer(): void {
    if (!isLoggedIn()) {
        setFlash('error', 'Silakan masuk atau daftar sebagai penyewa untuk memesan baju adat.');
        header('Location: index.php?page=login');
        exit;
    }
    if (!isCustomer()) {
        setFlash('error', 'Anda sedang masuk sebagai Admin. Gunakan menu Penyewaan di Panel Admin.');
        header('Location: index.php?page=transaksi');
        exit;
    }
}

function hitungHariTerlambat(string $tglRencana, ?string $tglBanding = null): int {
    $batas = strtotime($tglRencana);
    $aktual = strtotime($tglBanding ?: date('Y-m-d'));
    if ($batas === false || $aktual === false || $aktual <= $batas) {
        return 0;
    }
    return (int) floor(($aktual - $batas) / 86400);
}

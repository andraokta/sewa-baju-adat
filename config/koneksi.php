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

function assetUrl(string $relativePath): string {
    $clean = ltrim($relativePath, '/');
    $full = dirname(__DIR__) . '/' . $clean;
    $ver = file_exists($full) ? (string) filemtime($full) : '1';
    return $clean . '?v=' . $ver;
}

function formatRupiah($angka): string {
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}

function formatTanggalIndo($tanggal = null): string {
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

function verifyCsrfToken($token): bool {
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function setFlash(string $type, string $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlash() {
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

function requireLogin() {
    if (!isLoggedIn()) {
        setFlash('error', 'Silakan masuk terlebih dahulu untuk melanjutkan.');
        header('Location: index.php?page=login');
        exit;
    }
}

function requireAdmin() {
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

function requireCustomer() {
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

define('ONGKIR_KIRIM', 25000);

function parseDaftarUkuran($ukuranBaju = null): array {
    $raw = trim((string) ($ukuranBaju ?? ''));
    if ($raw === '') {
        return ['All Size'];
    }
    $parts = preg_split('/[\/,|]+/', $raw);
    $opsi = [];
    if (is_array($parts)) {
        foreach ($parts as $item) {
            $clean = trim($item);
            if ($clean !== '' && !in_array($clean, $opsi, true)) {
                $opsi[] = $clean;
            }
        }
    }
    return empty($opsi) ? ['All Size'] : $opsi;
}

function hitungHariTerlambat(string $tglRencana, $tglBanding = null): int {
    $batas = strtotime($tglRencana);
    $aktual = strtotime($tglBanding ?: date('Y-m-d'));
    if ($batas === false || $aktual === false || $aktual <= $batas) {
        return 0;
    }
    return (int) floor(($aktual - $batas) / 86400);
}

function simpanUploadGambar($file, string $subFolder = 'baju', string $prefix = 'baju'): array {
    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => null];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'message' => 'Gagal mengunggah file gambar. Pastikan ukuran maksimal 2 MB.'];
    }

    if ((int) ($file['size'] ?? 0) > 2 * 1024 * 1024) {
        return ['ok' => false, 'message' => 'Ukuran gambar maksimal 2 MB.'];
    }

    $tmpPath = (string) ($file['tmp_name'] ?? '');
    if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
        return ['ok' => false, 'message' => 'File unggahan tidak valid.'];
    }

    $mime = '';
    if (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmpPath);
    } elseif (function_exists('getimagesize')) {
        $info = @getimagesize($tmpPath);
        $mime = is_array($info) && isset($info['mime']) ? (string) $info['mime'] : '';
    }
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowed[$mime])) {
        return ['ok' => false, 'message' => 'Format gambar harus JPG, PNG, atau WEBP.'];
    }

    $safeFolder = preg_replace('/[^a-z0-9_-]/', '', strtolower($subFolder)) ?: 'baju';
    $uploadDir = dirname(__DIR__) . '/assets/uploads/' . $safeFolder;
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0755, true);
    }

    $filename = $prefix . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $destPath = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        return ['ok' => false, 'message' => 'Gagal menyimpan file gambar ke server.'];
    }

    return ['ok' => true, 'path' => 'assets/uploads/' . $safeFolder . '/' . $filename];
}

function simpanUploadGambarBaju($file): array {
    return simpanUploadGambar($file, 'baju', 'baju');
}

function generateKodeReferensi(string $prefix = 'PAY'): string {
    return strtoupper($prefix) . '-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
}

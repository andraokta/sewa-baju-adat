<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../model/model_auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?page=login');
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    setFlash('error', 'Sesi formulir tidak valid. Silakan coba lagi.');
    header('Location: ../index.php?page=login');
    exit;
}

$aksi = $_POST['aksi'] ?? '';

if ($aksi === 'login') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $pesanBajuId = isset($_POST['pesan_baju_id']) ? (int) $_POST['pesan_baju_id'] : 0;

    if ($username === '' || $password === '') {
        setFlash('error', 'Username dan kata sandi wajib diisi.');
        $q = $pesanBajuId > 0 ? '&pesan=' . $pesanBajuId : '';
        header('Location: ../index.php?page=login' . $q);
        exit;
    }

    $user = ambilUserByUsername($con, $username);
    if (!$user || !password_verify($password, $user['password_hash'])) {
        setFlash('error', 'Username atau kata sandi tidak cocok.');
        $q = $pesanBajuId > 0 ? '&pesan=' . $pesanBajuId : '';
        header('Location: ../index.php?page=login' . $q);
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'username' => $user['username'],
        'nama_lengkap' => $user['nama_lengkap'],
        'peran' => $user['peran'],
        'no_hp' => $user['no_hp'] ?? '',
        'no_identitas' => $user['no_identitas'] ?? '',
        'alamat' => $user['alamat'] ?? '',
    ];

    setFlash('success', 'Selamat datang kembali, ' . $user['nama_lengkap'] . '.');
    if ($user['peran'] === 'Admin') {
        header('Location: ../index.php?page=dashboard');
    } elseif ($pesanBajuId > 0) {
        header('Location: ../index.php?page=beranda&pesan=' . $pesanBajuId);
    } else {
        header('Location: ../index.php?page=beranda');
    }
    exit;
}

if ($aksi === 'register') {
    $namaLengkap = trim((string) ($_POST['nama_lengkap'] ?? ''));
    $username = strtolower(trim((string) ($_POST['username'] ?? '')));
    $noHp = trim((string) ($_POST['no_hp'] ?? ''));
    $noIdentitas = trim((string) ($_POST['no_identitas'] ?? ''));
    $alamat = trim((string) ($_POST['alamat'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $konfirmasi = (string) ($_POST['password_confirm'] ?? '');
    $pesanBajuId = isset($_POST['pesan_baju_id']) ? (int) $_POST['pesan_baju_id'] : 0;
    $q = $pesanBajuId > 0 ? '&pesan=' . $pesanBajuId : '';

    if ($namaLengkap === '' || $username === '' || $noHp === '' || $noIdentitas === '' || $password === '') {
        setFlash('error', 'Nama lengkap, username, No. WhatsApp, No. Identitas, dan kata sandi wajib diisi.');
        header('Location: ../index.php?page=register' . $q);
        exit;
    }

    if (!preg_match('/^[a-z0-9._-]{3,30}$/', $username)) {
        setFlash('error', 'Username harus 3 sampai 30 karakter (huruf kecil, angka, titik, atau garis bawah).');
        header('Location: ../index.php?page=register' . $q);
        exit;
    }

    if (strlen($password) < 6) {
        setFlash('error', 'Kata sandi minimal 6 karakter.');
        header('Location: ../index.php?page=register' . $q);
        exit;
    }

    if ($password !== $konfirmasi) {
        setFlash('error', 'Konfirmasi kata sandi tidak cocok.');
        header('Location: ../index.php?page=register' . $q);
        exit;
    }

    $hasil = daftarCustomer($con, [
        'nama_lengkap' => $namaLengkap,
        'username' => $username,
        'no_hp' => $noHp,
        'no_identitas' => $noIdentitas,
        'alamat' => $alamat,
        'password' => $password,
    ]);

    if (!$hasil['ok']) {
        setFlash('error', $hasil['message']);
        header('Location: ../index.php?page=register' . $q);
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $hasil['id'],
        'username' => $username,
        'nama_lengkap' => $namaLengkap,
        'peran' => 'Customer',
        'no_hp' => $noHp,
        'no_identitas' => $noIdentitas,
        'alamat' => $alamat,
    ];

    setFlash('success', 'Akun penyewa berhasil dibuat. Silakan pilih dan pesan baju adat yang diinginkan.');
    header('Location: ../index.php?page=beranda' . $q);
    exit;
}

if ($aksi === 'logout') {
    unset($_SESSION['user'], $_SESSION['csrf_token']);
    session_regenerate_id(true);
    setFlash('success', 'Anda telah keluar dari akun Wastra.');
    header('Location: ../index.php?page=beranda');
    exit;
}

header('Location: ../index.php?page=beranda');
exit;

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

    if ($username === '' || $password === '') {
        setFlash('error', 'Username dan kata sandi wajib diisi.');
        header('Location: ../index.php?page=login');
        exit;
    }

    $user = ambilUserByUsername($con, $username);
    if (!$user || !password_verify($password, $user['password_hash'])) {
        setFlash('error', 'Username atau kata sandi tidak cocok.');
        header('Location: ../index.php?page=login');
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'username' => $user['username'],
        'nama_lengkap' => $user['nama_lengkap'],
        'peran' => $user['peran'],
    ];

    setFlash('success', 'Selamat datang kembali, ' . $user['nama_lengkap'] . '.');
    header('Location: ../index.php?page=dashboard');
    exit;
}

if ($aksi === 'logout') {
    unset($_SESSION['user'], $_SESSION['csrf_token']);
    session_regenerate_id(true);
    setFlash('success', 'Anda telah keluar dari panel Wastra.');
    header('Location: ../index.php?page=login');
    exit;
}

header('Location: ../index.php?page=login');
exit;

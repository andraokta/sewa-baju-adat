<?php
function ambilUserByUsername(mysqli $con, string $username): ?array {
    $stmt = mysqli_prepare(
        $con,
        'SELECT id, username, password_hash, nama_lengkap, peran, no_hp, no_identitas, alamat
         FROM users WHERE username = ? LIMIT 1'
    );
    if (!$stmt) {
        return null;
    }
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
    return $row ?: null;
}

function daftarCustomer(mysqli $con, array $data): array {
    if (ambilUserByUsername($con, $data['username']) !== null) {
        return ['ok' => false, 'message' => 'Username sudah terdaftar. Pilih username lain.'];
    }

    $hash = password_hash($data['password'], PASSWORD_BCRYPT);
    $stmt = mysqli_prepare(
        $con,
        'INSERT INTO users (username, password_hash, nama_lengkap, peran, no_hp, no_identitas, alamat)
         VALUES (?, ?, ?, "Customer", ?, ?, ?)'
    );
    if (!$stmt) {
        return ['ok' => false, 'message' => 'Gagal memproses pendaftaran akun.'];
    }
    mysqli_stmt_bind_param(
        $stmt,
        'ssssss',
        $data['username'],
        $hash,
        $data['nama_lengkap'],
        $data['no_hp'],
        $data['no_identitas'],
        $data['alamat']
    );
    $ok = mysqli_stmt_execute($stmt);
    $newId = (int) mysqli_insert_id($con);
    mysqli_stmt_close($stmt);

    if (!$ok) {
        return ['ok' => false, 'message' => 'Gagal menyimpan akun baru ke database.'];
    }

    return ['ok' => true, 'id' => $newId];
}

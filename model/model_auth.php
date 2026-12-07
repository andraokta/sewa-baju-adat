<?php
function ambilUserByUsername(mysqli $con, string $username): ?array {
    $stmt = mysqli_prepare($con, 'SELECT id, username, password_hash, nama_lengkap, peran FROM users WHERE username = ? LIMIT 1');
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

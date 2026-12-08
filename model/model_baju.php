<?php
function ambilSemuaBaju(mysqli $con, string $keyword = '', string $kategori = ''): array {
    $sql = 'SELECT * FROM baju_adat WHERE 1=1';
    $types = '';
    $params = [];

    if ($keyword !== '') {
        $sql .= ' AND (kode_baju LIKE ? OR nama_baju LIKE ? OR asal_daerah LIKE ?)';
        $like = '%' . $keyword . '%';
        $types .= 'sss';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    if ($kategori !== '' && in_array($kategori, ['Pria', 'Wanita', 'Anak', 'Pasangan'], true)) {
        $sql .= ' AND kategori = ?';
        $types .= 's';
        $params[] = $kategori;
    }

    $sql .= ' ORDER BY id DESC';

    $stmt = mysqli_prepare($con, $sql);
    if (!$stmt) {
        return [];
    }

    if ($types !== '') {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $rows = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
    mysqli_stmt_close($stmt);
    return $rows;
}

function ambilBajuTersedia(mysqli $con): array {
    $res = mysqli_query($con, 'SELECT * FROM baju_adat WHERE stok_tersedia > 0 ORDER BY asal_daerah ASC, nama_baju ASC');
    return $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
}

function ambilBajuById(mysqli $con, int $id): ?array {
    $stmt = mysqli_prepare($con, 'SELECT * FROM baju_adat WHERE id = ? LIMIT 1');
    if (!$stmt) {
        return null;
    }
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
    return $row ?: null;
}

function ambilBajuByKode(mysqli $con, string $kode): ?array {
    $stmt = mysqli_prepare($con, 'SELECT * FROM baju_adat WHERE kode_baju = ? LIMIT 1');
    if (!$stmt) {
        return null;
    }
    mysqli_stmt_bind_param($stmt, 's', $kode);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    mysqli_stmt_close($stmt);
    return $row ?: null;
}

function generateKodeBaju(mysqli $con, string $asalDaerah, string $namaBaju): string {
    $cleanDaerah = strtoupper(preg_replace('/[^A-Za-z]/', '', $asalDaerah));
    $cleanNama = strtoupper(preg_replace('/[^A-Za-z]/', '', $namaBaju));
    $prefixDaerah = substr($cleanDaerah . 'XX', 0, 2);
    $prefixNama = substr($cleanNama . 'XX', 0, 2);

    $res = mysqli_query($con, 'SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM baju_adat');
    $next = 1;
    if ($res) {
        $row = mysqli_fetch_assoc($res);
        $next = (int) ($row['next_id'] ?? 1);
    }

    $kode = sprintf('%s-%s-%02d', $prefixDaerah, $prefixNama, $next);
    while (ambilBajuByKode($con, $kode) !== null) {
        $next++;
        $kode = sprintf('%s-%s-%02d', $prefixDaerah, $prefixNama, $next);
    }
    return $kode;
}

function tambahBaju(mysqli $con, array $data): bool {
    $stmt = mysqli_prepare(
        $con,
        'INSERT INTO baju_adat (kode_baju, nama_baju, asal_daerah, kategori, ukuran, stok_total, stok_tersedia, harga_sewa, denda_per_hari, deskripsi, gambar)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    if (!$stmt) {
        return false;
    }
    mysqli_stmt_bind_param(
        $stmt,
        'sssssiiiiss',
        $data['kode_baju'],
        $data['nama_baju'],
        $data['asal_daerah'],
        $data['kategori'],
        $data['ukuran'],
        $data['stok_total'],
        $data['stok_tersedia'],
        $data['harga_sewa'],
        $data['denda_per_hari'],
        $data['deskripsi'],
        $data['gambar']
    );
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function ubahBaju(mysqli $con, int $id, array $data): bool {
    $stmt = mysqli_prepare(
        $con,
        'UPDATE baju_adat
         SET nama_baju = ?, asal_daerah = ?, kategori = ?, ukuran = ?,
             stok_total = ?, stok_tersedia = ?, harga_sewa = ?, denda_per_hari = ?, deskripsi = ?, gambar = ?
         WHERE id = ?'
    );
    if (!$stmt) {
        return false;
    }
    mysqli_stmt_bind_param(
        $stmt,
        'ssssiiiissi',
        $data['nama_baju'],
        $data['asal_daerah'],
        $data['kategori'],
        $data['ukuran'],
        $data['stok_total'],
        $data['stok_tersedia'],
        $data['harga_sewa'],
        $data['denda_per_hari'],
        $data['deskripsi'],
        $data['gambar'],
        $id
    );
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function cekBajuDipakaiTransaksi(mysqli $con, int $id): int {
    $stmt = mysqli_prepare($con, 'SELECT COUNT(*) AS total FROM transaksi_sewa WHERE baju_id = ?');
    if (!$stmt) {
        return 0;
    }
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : ['total' => 0];
    mysqli_stmt_close($stmt);
    return (int) $row['total'];
}

function hapusBaju(mysqli $con, int $id): bool {
    $stmt = mysqli_prepare($con, 'DELETE FROM baju_adat WHERE id = ?');
    if (!$stmt) {
        return false;
    }
    mysqli_stmt_bind_param($stmt, 'i', $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function ringkasanBaju(mysqli $con): array {
    $res = mysqli_query(
        $con,
        'SELECT COUNT(*) AS total_jenis,
                COALESCE(SUM(stok_total), 0) AS total_unit,
                COALESCE(SUM(stok_tersedia), 0) AS unit_tersedia
         FROM baju_adat'
    );
    return $res ? (mysqli_fetch_assoc($res) ?: ['total_jenis' => 0, 'total_unit' => 0, 'unit_tersedia' => 0]) : ['total_jenis' => 0, 'total_unit' => 0, 'unit_tersedia' => 0];
}

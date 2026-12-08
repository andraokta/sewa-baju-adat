<?php
function ambilSemuaTransaksi(mysqli $con, string $status = '', string $keyword = ''): array {
    $sql = 'SELECT t.*, b.kode_baju, b.nama_baju, b.asal_daerah, b.ukuran
            FROM transaksi_sewa t
            INNER JOIN baju_adat b ON b.id = t.baju_id
            WHERE 1=1';
    $types = '';
    $params = [];

    if (in_array($status, ['Menunggu Konfirmasi', 'Disewa', 'Dikembalikan', 'Dibatalkan'], true)) {
        $sql .= ' AND t.status = ?';
        $types .= 's';
        $params[] = $status;
    } elseif ($status === 'Terlambat') {
        $sql .= ' AND t.status = "Disewa" AND t.tgl_rencana_kembali < CURDATE()';
    }

    if ($keyword !== '') {
        $sql .= ' AND (t.kode_transaksi LIKE ? OR t.nama_penyewa LIKE ? OR b.nama_baju LIKE ? OR t.no_hp LIKE ?)';
        $like = '%' . $keyword . '%';
        $types .= 'ssss';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    $sql .= ' ORDER BY FIELD(t.status, "Menunggu Konfirmasi", "Disewa", "Dikembalikan", "Dibatalkan"), t.id DESC';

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

function ambilTransaksiByCustomer(mysqli $con, int $customerId): array {
    $stmt = mysqli_prepare(
        $con,
        'SELECT t.*, b.kode_baju, b.nama_baju, b.asal_daerah, b.kategori, b.ukuran
         FROM transaksi_sewa t
         INNER JOIN baju_adat b ON b.id = t.baju_id
         WHERE t.customer_id = ?
         ORDER BY FIELD(t.status, "Menunggu Konfirmasi", "Disewa", "Dikembalikan", "Dibatalkan"), t.id DESC'
    );
    if (!$stmt) {
        return [];
    }
    mysqli_stmt_bind_param($stmt, 'i', $customerId);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $rows = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
    mysqli_stmt_close($stmt);
    return $rows;
}

function ambilTransaksiById(mysqli $con, int $id): ?array {
    $stmt = mysqli_prepare(
        $con,
        'SELECT t.*, b.kode_baju, b.nama_baju, b.asal_daerah, b.kategori, b.ukuran
         FROM transaksi_sewa t
         INNER JOIN baju_adat b ON b.id = t.baju_id
         WHERE t.id = ? LIMIT 1'
    );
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

function generateKodeTransaksi(mysqli $con, string $tglSewa): string {
    $datePart = date('Ymd', strtotime($tglSewa) ?: time());
    $res = mysqli_query($con, 'SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM transaksi_sewa');
    $next = 1;
    if ($res) {
        $row = mysqli_fetch_assoc($res);
        $next = (int) ($row['next_id'] ?? 1);
    }
    return sprintf('SW-%s-%03d', $datePart, $next);
}

function buatTransaksiSewa(mysqli $con, array $data): array {
    mysqli_begin_transaction($con);
    try {
        $stmtLock = mysqli_prepare($con, 'SELECT id, nama_baju, ukuran, stok_tersedia, harga_sewa, denda_per_hari FROM baju_adat WHERE id = ? FOR UPDATE');
        mysqli_stmt_bind_param($stmtLock, 'i', $data['baju_id']);
        mysqli_stmt_execute($stmtLock);
        $resBaju = mysqli_stmt_get_result($stmtLock);
        $baju = $resBaju ? mysqli_fetch_assoc($resBaju) : null;
        mysqli_stmt_close($stmtLock);

        if (!$baju) {
            mysqli_rollback($con);
            return ['ok' => false, 'message' => 'Baju adat yang dipilih tidak ditemukan.'];
        }

        if ((int) $baju['stok_tersedia'] < $data['jumlah_sewa']) {
            mysqli_rollback($con);
            return ['ok' => false, 'message' => 'Stok tersedia tidak mencukupi (tersisa ' . (int) $baju['stok_tersedia'] . ' unit).'];
        }

        $opsiUkuran = parseDaftarUkuran($baju['ukuran'] ?? 'All Size');
        $ukuranDipilih = trim((string) ($data['ukuran_dipilih'] ?? ''));
        if ($ukuranDipilih === '') {
            $ukuranDipilih = $opsiUkuran[0];
        } elseif (!in_array($ukuranDipilih, $opsiUkuran, true)) {
            mysqli_rollback($con);
            return ['ok' => false, 'message' => 'Ukuran yang dipilih tidak tersedia untuk busana ini (tersedia: ' . implode(', ', $opsiUkuran) . ').'];
        }

        $hargaSatuan = (int) $baju['harga_sewa'];
        $dendaSatuan = (int) $baju['denda_per_hari'];
        $metodePengambilan = ($data['metode_pengambilan'] ?? 'Ambil di Tempat') === 'Dikirim' ? 'Dikirim' : 'Ambil di Tempat';
        $ongkir = $metodePengambilan === 'Dikirim' ? ONGKIR_KIRIM : 0;
        $totalBiayaSewa = $hargaSatuan * $data['lama_sewa'] * $data['jumlah_sewa'];
        $totalTagihan = $totalBiayaSewa + $ongkir;

        $nominalDp = isset($data['nominal_dp']) ? (int) $data['nominal_dp'] : (int) round($totalTagihan * 0.5);
        if ($nominalDp < 0) {
            $nominalDp = 0;
        }
        if ($nominalDp > $totalTagihan) {
            $nominalDp = $totalTagihan;
        }
        $sisaBayar = $totalTagihan - $nominalDp;
        if ($sisaBayar === 0 && $totalTagihan > 0) {
            $statusPembayaran = 'Lunas';
        } elseif ($nominalDp > 0) {
            $statusPembayaran = 'DP Dibayar';
        } else {
            $statusPembayaran = 'Belum Bayar';
        }

        $kodeTransaksi = generateKodeTransaksi($con, $data['tgl_sewa']);
        $statusAwal = ($data['status_awal'] ?? 'Disewa') === 'Menunggu Konfirmasi' ? 'Menunggu Konfirmasi' : 'Disewa';
        $customerId = isset($data['customer_id']) && $data['customer_id'] > 0 ? (int) $data['customer_id'] : null;
        $metodeDp = trim((string) ($data['metode_dp'] ?? 'Transfer BCA'));
        if ($metodeDp === '') {
            $metodeDp = 'Transfer BCA';
        }
        $refDp = trim((string) ($data['ref_dp'] ?? ''));
        if ($refDp === '' && $nominalDp > 0) {
            $refDp = generateKodeReferensi($statusPembayaran === 'Lunas' ? 'LNS' : 'DP');
        }
        $statusPengiriman = $statusAwal === 'Disewa'
            ? ($metodePengambilan === 'Dikirim' ? 'Menunggu' : 'Siap Diambil')
            : 'Menunggu';

        $stmtIns = mysqli_prepare(
            $con,
            'INSERT INTO transaksi_sewa (
                kode_transaksi, baju_id, customer_id, nama_penyewa, no_hp, no_identitas, alamat_penyewa, metode_pengambilan,
                ukuran_dipilih, jumlah_sewa, tgl_sewa, tgl_rencana_kembali, lama_sewa,
                harga_satuan, denda_satuan, ongkir, total_biaya_sewa, nominal_dp, sisa_bayar, total_bayar,
                status_pembayaran, metode_dp, ref_dp, status_pengiriman, status, catatan, created_by
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param(
            $stmtIns,
            'siissssssissiiiiiiiissssssi',
            $kodeTransaksi,
            $data['baju_id'],
            $customerId,
            $data['nama_penyewa'],
            $data['no_hp'],
            $data['no_identitas'],
            $data['alamat_penyewa'],
            $metodePengambilan,
            $ukuranDipilih,
            $data['jumlah_sewa'],
            $data['tgl_sewa'],
            $data['tgl_rencana_kembali'],
            $data['lama_sewa'],
            $hargaSatuan,
            $dendaSatuan,
            $ongkir,
            $totalBiayaSewa,
            $nominalDp,
            $sisaBayar,
            $totalTagihan,
            $statusPembayaran,
            $metodeDp,
            $refDp,
            $statusPengiriman,
            $statusAwal,
            $data['catatan'],
            $data['created_by']
        );
        $okIns = mysqli_stmt_execute($stmtIns);
        $insertedId = (int) mysqli_insert_id($con);
        mysqli_stmt_close($stmtIns);

        if (!$okIns) {
            mysqli_rollback($con);
            return ['ok' => false, 'message' => 'Gagal menyimpan transaksi sewa ke database.'];
        }

        $stmtStok = mysqli_prepare($con, 'UPDATE baju_adat SET stok_tersedia = stok_tersedia - ? WHERE id = ?');
        mysqli_stmt_bind_param($stmtStok, 'ii', $data['jumlah_sewa'], $data['baju_id']);
        $okStok = mysqli_stmt_execute($stmtStok);
        mysqli_stmt_close($stmtStok);

        if (!$okStok) {
            mysqli_rollback($con);
            return ['ok' => false, 'message' => 'Gagal memperbarui stok baju adat.'];
        }

        mysqli_commit($con);
        return ['ok' => true, 'id' => $insertedId, 'kode' => $kodeTransaksi];
    } catch (Throwable $e) {
        mysqli_rollback($con);
        return ['ok' => false, 'message' => 'Terjadi kesalahan saat memproses penyewaan.'];
    }
}

function konfirmasiPesanan(mysqli $con, int $transaksiId): array {
    $trx = ambilTransaksiById($con, $transaksiId);
    if (!$trx || $trx['status'] !== 'Menunggu Konfirmasi') {
        return ['ok' => false, 'message' => 'Pesanan tidak ditemukan atau sudah dikonfirmasi sebelumnya.'];
    }

    $nextPengiriman = ($trx['metode_pengambilan'] ?? 'Ambil di Tempat') === 'Dikirim' ? 'Menunggu' : 'Siap Diambil';
    $stmt = mysqli_prepare(
        $con,
        'UPDATE transaksi_sewa SET status = "Disewa", status_pengiriman = ? WHERE id = ? AND status = "Menunggu Konfirmasi"'
    );
    if (!$stmt) {
        return ['ok' => false, 'message' => 'Gagal memproses konfirmasi pesanan.'];
    }
    mysqli_stmt_bind_param($stmt, 'si', $nextPengiriman, $transaksiId);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($affected < 1) {
        return ['ok' => false, 'message' => 'Pesanan tidak ditemukan atau sudah dikonfirmasi sebelumnya.'];
    }
    return ['ok' => true];
}

function ajukanPelunasanTransaksi(mysqli $con, int $transaksiId, int $customerId, string $metodePelunasan, string $refPelunasan): array {
    $refFinal = trim($refPelunasan) !== '' ? trim($refPelunasan) : generateKodeReferensi('LNS');
    $stmt = mysqli_prepare(
        $con,
        'UPDATE transaksi_sewa
         SET metode_pelunasan = ?, ref_pelunasan = ?, status_pembayaran = "Menunggu Verifikasi Lunas"
         WHERE id = ? AND customer_id = ? AND sisa_bayar > 0 AND status IN ("Menunggu Konfirmasi", "Disewa")'
    );
    if (!$stmt) {
        return ['ok' => false, 'message' => 'Gagal menyimpan konfirmasi pelunasan.'];
    }
    mysqli_stmt_bind_param($stmt, 'ssii', $metodePelunasan, $refFinal, $transaksiId, $customerId);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    if ($affected < 1) {
        return ['ok' => false, 'message' => 'Pesanan tidak ditemukan, sudah lunas, atau sudah selesai.'];
    }
    return ['ok' => true, 'ref' => $refFinal];
}

function ajukanPengembalianCustomer(mysqli $con, int $transaksiId, int $customerId, string $metodeKembali, string $catatanKembali = ''): array {
    $trx = ambilTransaksiById($con, $transaksiId);
    if (!$trx || (int) ($trx['customer_id'] ?? 0) !== $customerId || $trx['status'] !== 'Disewa') {
        return ['ok' => false, 'message' => 'Pesanan tidak ditemukan atau tidak sedang dalam status disewa.'];
    }

    $catatanFinal = trim((string) ($trx['catatan'] ?? ''));
    if (trim($catatanKembali) !== '') {
        $catatanFinal = $catatanFinal !== ''
            ? ($catatanFinal . ' | Info Kembali: ' . trim($catatanKembali))
            : ('Info Kembali: ' . trim($catatanKembali));
    }

    $stmt = mysqli_prepare(
        $con,
        'UPDATE transaksi_sewa
         SET status_pengiriman = "Pengajuan Kembali", metode_pengembalian = ?, catatan = ?
         WHERE id = ? AND customer_id = ? AND status = "Disewa"'
    );
    if (!$stmt) {
        return ['ok' => false, 'message' => 'Gagal mengajukan pengembalian busana.'];
    }
    mysqli_stmt_bind_param($stmt, 'ssii', $metodeKembali, $catatanFinal, $transaksiId, $customerId);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    if ($affected < 1) {
        return ['ok' => false, 'message' => 'Pengajuan pengembalian tidak dapat diproses.'];
    }
    return ['ok' => true, 'kode' => $trx['kode_transaksi']];
}

function kirimPesananKurir(mysqli $con, int $transaksiId): array {
    $resi = sprintf('KRR-%s-%03d', date('Ymd'), $transaksiId);
    $stmt = mysqli_prepare(
        $con,
        'UPDATE transaksi_sewa
         SET status_pengiriman = "Dalam Pengiriman", no_resi = ?
         WHERE id = ? AND status = "Disewa" AND metode_pengambilan = "Dikirim"'
    );
    if (!$stmt) {
        return ['ok' => false, 'message' => 'Gagal memperbarui status pengiriman.'];
    }
    mysqli_stmt_bind_param($stmt, 'si', $resi, $transaksiId);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    if ($affected < 1) {
        return ['ok' => false, 'message' => 'Pesanan tidak dapat dikirim (pastikan status Disewa & metode Dikirim).'];
    }
    return ['ok' => true, 'resi' => $resi];
}

function tandaiSudahDiterima(mysqli $con, int $transaksiId, ?int $customerIdFilter = null): array {
    $sql = 'UPDATE transaksi_sewa SET status_pengiriman = "Sudah Diterima" WHERE id = ? AND status = "Disewa"';
    if ($customerIdFilter !== null) {
        $sql .= ' AND customer_id = ?';
    }
    $stmt = mysqli_prepare($con, $sql);
    if (!$stmt) {
        return ['ok' => false, 'message' => 'Gagal memperbarui status penerimaan.'];
    }
    if ($customerIdFilter !== null) {
        mysqli_stmt_bind_param($stmt, 'ii', $transaksiId, $customerIdFilter);
    } else {
        mysqli_stmt_bind_param($stmt, 'i', $transaksiId);
    }
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    if ($affected < 1) {
        return ['ok' => false, 'message' => 'Pesanan tidak ditemukan atau belum berstatus Disewa.'];
    }
    return ['ok' => true];
}

function lunasiPembayaran(mysqli $con, int $transaksiId): array {
    $stmt = mysqli_prepare(
        $con,
        'UPDATE transaksi_sewa
         SET nominal_dp = total_bayar, sisa_bayar = 0, status_pembayaran = "Lunas"
         WHERE id = ? AND status IN ("Menunggu Konfirmasi", "Disewa") AND sisa_bayar > 0'
    );
    if (!$stmt) {
        return ['ok' => false, 'message' => 'Gagal memperbarui status pelunasan.'];
    }
    mysqli_stmt_bind_param($stmt, 'i', $transaksiId);
    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    if ($affected < 1) {
        return ['ok' => false, 'message' => 'Transaksi sudah lunas atau tidak ditemukan.'];
    }
    return ['ok' => true];
}

function batalkanPesanan(mysqli $con, int $transaksiId, ?int $customerIdFilter = null): array {
    mysqli_begin_transaction($con);
    try {
        $stmtLock = mysqli_prepare($con, 'SELECT id, kode_transaksi, baju_id, customer_id, jumlah_sewa, status FROM transaksi_sewa WHERE id = ? FOR UPDATE');
        mysqli_stmt_bind_param($stmtLock, 'i', $transaksiId);
        mysqli_stmt_execute($stmtLock);
        $res = mysqli_stmt_get_result($stmtLock);
        $trx = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmtLock);

        if (!$trx) {
            mysqli_rollback($con);
            return ['ok' => false, 'message' => 'Pesanan tidak ditemukan.'];
        }

        if ($customerIdFilter !== null && (int) ($trx['customer_id'] ?? 0) !== $customerIdFilter) {
            mysqli_rollback($con);
            return ['ok' => false, 'message' => 'Anda tidak berhak membatalkan pesanan ini.'];
        }

        if ($trx['status'] !== 'Menunggu Konfirmasi') {
            mysqli_rollback($con);
            return ['ok' => false, 'message' => 'Hanya pesanan berstatus Menunggu Konfirmasi yang dapat dibatalkan.'];
        }

        $stmtUpd = mysqli_prepare($con, 'UPDATE transaksi_sewa SET status = "Dibatalkan" WHERE id = ?');
        mysqli_stmt_bind_param($stmtUpd, 'i', $transaksiId);
        $okUpd = mysqli_stmt_execute($stmtUpd);
        mysqli_stmt_close($stmtUpd);

        if (!$okUpd) {
            mysqli_rollback($con);
            return ['ok' => false, 'message' => 'Gagal memperbarui status pesanan.'];
        }

        $stmtStok = mysqli_prepare($con, 'UPDATE baju_adat SET stok_tersedia = LEAST(stok_total, stok_tersedia + ?) WHERE id = ?');
        $jml = (int) $trx['jumlah_sewa'];
        $bajuId = (int) $trx['baju_id'];
        mysqli_stmt_bind_param($stmtStok, 'ii', $jml, $bajuId);
        mysqli_stmt_execute($stmtStok);
        mysqli_stmt_close($stmtStok);

        mysqli_commit($con);
        return ['ok' => true, 'kode' => $trx['kode_transaksi']];
    } catch (Throwable $e) {
        mysqli_rollback($con);
        return ['ok' => false, 'message' => 'Terjadi kesalahan saat membatalkan pesanan.'];
    }
}

function prosesPengembalian(mysqli $con, int $transaksiId, string $tglKembaliAktual, string $catatanTambahan = ''): array {
    mysqli_begin_transaction($con);
    try {
        $stmtLock = mysqli_prepare($con, 'SELECT * FROM transaksi_sewa WHERE id = ? FOR UPDATE');
        mysqli_stmt_bind_param($stmtLock, 'i', $transaksiId);
        mysqli_stmt_execute($stmtLock);
        $res = mysqli_stmt_get_result($stmtLock);
        $trx = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmtLock);

        if (!$trx) {
            mysqli_rollback($con);
            return ['ok' => false, 'message' => 'Transaksi tidak ditemukan.'];
        }

        if ($trx['status'] !== 'Disewa') {
            mysqli_rollback($con);
            return ['ok' => false, 'message' => 'Hanya transaksi berstatus Sedang Disewa yang dapat diproses pengembaliannya.'];
        }

        $hariTerlambat = hitungHariTerlambat($trx['tgl_rencana_kembali'], $tglKembaliAktual);
        $totalDenda = $hariTerlambat * (int) $trx['denda_satuan'] * (int) $trx['jumlah_sewa'];
        $totalBayar = (int) $trx['total_biaya_sewa'] + (int) ($trx['ongkir'] ?? 0) + $totalDenda;
        $sisaPelunasan = max(0, $totalBayar - (int) ($trx['nominal_dp'] ?? 0));

        $catatanFinal = trim((string) ($trx['catatan'] ?? ''));
        if ($catatanTambahan !== '') {
            $catatanFinal = $catatanFinal !== '' ? ($catatanFinal . ' | Kembali: ' . $catatanTambahan) : ('Kembali: ' . $catatanTambahan);
        }

        $stmtUpd = mysqli_prepare(
            $con,
            'UPDATE transaksi_sewa
             SET tgl_kembali_aktual = ?, hari_terlambat = ?, total_denda = ?, total_bayar = ?, sisa_bayar = 0, status_pembayaran = "Lunas", status_pengiriman = "Sudah Diterima", status = "Dikembalikan", catatan = ?
             WHERE id = ?'
        );
        mysqli_stmt_bind_param($stmtUpd, 'siiisi', $tglKembaliAktual, $hariTerlambat, $totalDenda, $totalBayar, $catatanFinal, $transaksiId);
        $okUpd = mysqli_stmt_execute($stmtUpd);
        mysqli_stmt_close($stmtUpd);

        if (!$okUpd) {
            mysqli_rollback($con);
            return ['ok' => false, 'message' => 'Gagal menyimpan status pengembalian.'];
        }

        $stmtStok = mysqli_prepare(
            $con,
            'UPDATE baju_adat SET stok_tersedia = LEAST(stok_total, stok_tersedia + ?) WHERE id = ?'
        );
        $jml = (int) $trx['jumlah_sewa'];
        $bajuId = (int) $trx['baju_id'];
        mysqli_stmt_bind_param($stmtStok, 'ii', $jml, $bajuId);
        $okStok = mysqli_stmt_execute($stmtStok);
        mysqli_stmt_close($stmtStok);

        if (!$okStok) {
            mysqli_rollback($con);
            return ['ok' => false, 'message' => 'Gagal mengembalikan stok baju adat.'];
        }

        mysqli_commit($con);
        return [
            'ok' => true,
            'kode' => $trx['kode_transaksi'],
            'hari_terlambat' => $hariTerlambat,
            'total_denda' => $totalDenda,
            'total_bayar' => $totalBayar,
            'sisa_pelunasan' => $sisaPelunasan
        ];
    } catch (Throwable $e) {
        mysqli_rollback($con);
        return ['ok' => false, 'message' => 'Terjadi kesalahan saat memproses pengembalian.'];
    }
}

function hapusTransaksi(mysqli $con, int $transaksiId): array {
    mysqli_begin_transaction($con);
    try {
        $stmtLock = mysqli_prepare($con, 'SELECT id, kode_transaksi, baju_id, jumlah_sewa, status FROM transaksi_sewa WHERE id = ? FOR UPDATE');
        mysqli_stmt_bind_param($stmtLock, 'i', $transaksiId);
        mysqli_stmt_execute($stmtLock);
        $res = mysqli_stmt_get_result($stmtLock);
        $trx = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmtLock);

        if (!$trx) {
            mysqli_rollback($con);
            return ['ok' => false, 'message' => 'Transaksi tidak ditemukan.'];
        }

        if ($trx['status'] === 'Disewa' || $trx['status'] === 'Menunggu Konfirmasi') {
            $stmtStok = mysqli_prepare(
                $con,
                'UPDATE baju_adat SET stok_tersedia = LEAST(stok_total, stok_tersedia + ?) WHERE id = ?'
            );
            $jml = (int) $trx['jumlah_sewa'];
            $bajuId = (int) $trx['baju_id'];
            mysqli_stmt_bind_param($stmtStok, 'ii', $jml, $bajuId);
            mysqli_stmt_execute($stmtStok);
            mysqli_stmt_close($stmtStok);
        }

        $stmtDel = mysqli_prepare($con, 'DELETE FROM transaksi_sewa WHERE id = ?');
        mysqli_stmt_bind_param($stmtDel, 'i', $transaksiId);
        $okDel = mysqli_stmt_execute($stmtDel);
        mysqli_stmt_close($stmtDel);

        if (!$okDel) {
            mysqli_rollback($con);
            return ['ok' => false, 'message' => 'Gagal menghapus transaksi.'];
        }

        mysqli_commit($con);
        return ['ok' => true, 'kode' => $trx['kode_transaksi']];
    } catch (Throwable $e) {
        mysqli_rollback($con);
        return ['ok' => false, 'message' => 'Terjadi kesalahan saat menghapus transaksi.'];
    }
}

function ringkasanTransaksi(mysqli $con): array {
    $res = mysqli_query(
        $con,
        'SELECT
            SUM(CASE WHEN status = "Menunggu Konfirmasi" THEN 1 ELSE 0 END) AS menunggu_konfirmasi,
            SUM(CASE WHEN status = "Disewa" THEN 1 ELSE 0 END) AS aktif_disewa,
            SUM(CASE WHEN status = "Disewa" AND tgl_rencana_kembali < CURDATE() THEN 1 ELSE 0 END) AS jumlah_terlambat,
            SUM(CASE WHEN status = "Dikembalikan" THEN 1 ELSE 0 END) AS total_selesai,
            COALESCE(SUM(CASE WHEN status IN ("Disewa", "Dikembalikan") THEN total_bayar ELSE 0 END), 0) AS total_pendapatan,
            COALESCE(SUM(CASE WHEN status = "Dikembalikan" THEN total_denda ELSE 0 END), 0) AS total_denda
         FROM transaksi_sewa'
    );
    $row = $res ? mysqli_fetch_assoc($res) : null;
    return [
        'menunggu_konfirmasi' => (int) ($row['menunggu_konfirmasi'] ?? 0),
        'aktif_disewa' => (int) ($row['aktif_disewa'] ?? 0),
        'jumlah_terlambat' => (int) ($row['jumlah_terlambat'] ?? 0),
        'total_selesai' => (int) ($row['total_selesai'] ?? 0),
        'total_pendapatan' => (int) ($row['total_pendapatan'] ?? 0),
        'total_denda' => (int) ($row['total_denda'] ?? 0),
    ];
}

function ambilLaporanTransaksi(mysqli $con, string $dari, string $sampai, string $status = ''): array {
    $sql = 'SELECT t.*, b.kode_baju, b.nama_baju, b.asal_daerah
            FROM transaksi_sewa t
            INNER JOIN baju_adat b ON b.id = t.baju_id
            WHERE t.tgl_sewa BETWEEN ? AND ?';
    $types = 'ss';
    $params = [$dari, $sampai];

    if (in_array($status, ['Menunggu Konfirmasi', 'Disewa', 'Dikembalikan', 'Dibatalkan'], true)) {
        $sql .= ' AND t.status = ?';
        $types .= 's';
        $params[] = $status;
    } else {
        $sql .= ' AND t.status != "Dibatalkan"';
    }

    $sql .= ' ORDER BY t.tgl_sewa DESC, t.id DESC';

    $stmt = mysqli_prepare($con, $sql);
    if (!$stmt) {
        return [];
    }
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $rows = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
    mysqli_stmt_close($stmt);
    return $rows;
}

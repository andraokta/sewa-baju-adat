<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../model/model_transaksi.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?page=transaksi');
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    setFlash('error', 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    header('Location: ../index.php?page=transaksi');
    exit;
}

$aksi = $_POST['aksi'] ?? '';

if ($aksi === 'buat_sewa') {
    $bajuId = (int) ($_POST['baju_id'] ?? 0);
    $namaPenyewa = trim((string) ($_POST['nama_penyewa'] ?? ''));
    $noHp = trim((string) ($_POST['no_hp'] ?? ''));
    $noIdentitas = trim((string) ($_POST['no_identitas'] ?? ''));
    $alamatPenyewa = trim((string) ($_POST['alamat_penyewa'] ?? ''));
    $jumlahSewa = (int) ($_POST['jumlah_sewa'] ?? 1);
    $tglSewa = trim((string) ($_POST['tgl_sewa'] ?? date('Y-m-d')));
    $tglRencanaKembali = trim((string) ($_POST['tgl_rencana_kembali'] ?? ''));
    $catatan = trim((string) ($_POST['catatan'] ?? ''));

    if ($bajuId <= 0 || $namaPenyewa === '' || $noHp === '' || $noIdentitas === '' || $jumlahSewa < 1 || $tglSewa === '' || $tglRencanaKembali === '') {
        setFlash('error', 'Lengkapi data penyewa, pilihan baju adat, jumlah unit, dan tanggal sewa terlebih dahulu.');
        header('Location: ../index.php?page=transaksi');
        exit;
    }

    $tsMulai = strtotime($tglSewa);
    $tsKembali = strtotime($tglRencanaKembali);
    if ($tsMulai === false || $tsKembali === false || $tsKembali < $tsMulai) {
        setFlash('error', 'Tanggal rencana kembali tidak boleh lebih awal dari tanggal sewa.');
        header('Location: ../index.php?page=transaksi');
        exit;
    }

    $lamaSewa = max(1, (int) floor(($tsKembali - $tsMulai) / 86400));

    $hasil = buatTransaksiSewa($con, [
        'baju_id' => $bajuId,
        'nama_penyewa' => $namaPenyewa,
        'no_hp' => $noHp,
        'no_identitas' => $noIdentitas,
        'alamat_penyewa' => $alamatPenyewa,
        'jumlah_sewa' => $jumlahSewa,
        'tgl_sewa' => $tglSewa,
        'tgl_rencana_kembali' => $tglRencanaKembali,
        'lama_sewa' => $lamaSewa,
        'catatan' => $catatan,
        'created_by' => (int) ($_SESSION['user']['id'] ?? 1),
    ]);

    if ($hasil['ok']) {
        setFlash('success', 'Transaksi sewa ' . $hasil['kode'] . ' berhasil dicatat dan stok baju telah diperbarui.');
    } else {
        setFlash('error', $hasil['message']);
    }
    header('Location: ../index.php?page=transaksi');
    exit;
}

if ($aksi === 'kembalikan') {
    $id = (int) ($_POST['transaksi_id'] ?? 0);
    $tglKembaliAktual = trim((string) ($_POST['tgl_kembali_aktual'] ?? date('Y-m-d')));
    $catatanKembali = trim((string) ($_POST['catatan_kembali'] ?? ''));

    if ($id <= 0 || strtotime($tglKembaliAktual) === false) {
        setFlash('error', 'Data pengembalian tidak valid.');
        header('Location: ../index.php?page=transaksi');
        exit;
    }

    $hasil = prosesPengembalian($con, $id, $tglKembaliAktual, $catatanKembali);
    if ($hasil['ok']) {
        $infoDenda = $hasil['hari_terlambat'] > 0
            ? ' Terlambat ' . $hasil['hari_terlambat'] . ' hari dengan denda ' . formatRupiah($hasil['total_denda']) . '.'
            : ' Tepat waktu tanpa denda.';
        setFlash('success', 'Pengembalian ' . $hasil['kode'] . ' selesai dicatat.' . $infoDenda . ' Total bayar: ' . formatRupiah($hasil['total_bayar']) . '.');
    } else {
        setFlash('error', $hasil['message']);
    }
    header('Location: ../index.php?page=transaksi');
    exit;
}

if ($aksi === 'hapus') {
    $id = (int) ($_POST['transaksi_id'] ?? 0);
    $hasil = hapusTransaksi($con, $id);
    if ($hasil['ok']) {
        setFlash('success', 'Transaksi ' . $hasil['kode'] . ' berhasil dihapus dan stok telah disesuaikan.');
    } else {
        setFlash('error', $hasil['message']);
    }
    header('Location: ../index.php?page=transaksi');
    exit;
}

header('Location: ../index.php?page=transaksi');
exit;

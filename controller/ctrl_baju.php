<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../model/model_baju.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?page=katalog');
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    setFlash('error', 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    header('Location: ../index.php?page=katalog');
    exit;
}

$aksi = $_POST['aksi'] ?? '';

if ($aksi === 'tambah' || $aksi === 'ubah') {
    $namaBaju = trim((string) ($_POST['nama_baju'] ?? ''));
    $asalDaerah = trim((string) ($_POST['asal_daerah'] ?? ''));
    $kategori = (string) ($_POST['kategori'] ?? 'Wanita');
    $ukuran = trim((string) ($_POST['ukuran'] ?? 'All Size'));
    $stokTotal = (int) ($_POST['stok_total'] ?? 0);
    $hargaSewa = (int) ($_POST['harga_sewa'] ?? 0);
    $dendaPerHari = (int) ($_POST['denda_per_hari'] ?? 0);
    $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));

    if (!in_array($kategori, ['Pria', 'Wanita', 'Anak', 'Pasangan'], true)) {
        $kategori = 'Wanita';
    }

    if ($namaBaju === '' || $asalDaerah === '' || $stokTotal < 1 || $hargaSewa < 1000) {
        setFlash('error', 'Nama baju, asal daerah, stok (minimal 1), dan tarif sewa (minimal Rp 1.000) wajib diisi dengan benar.');
        $redirectEdit = ($aksi === 'ubah' && !empty($_POST['id'])) ? '&edit=' . (int) $_POST['id'] : '';
        header('Location: ../index.php?page=katalog' . $redirectEdit);
        exit;
    }

    if ($dendaPerHari < 0) {
        $dendaPerHari = 0;
    }

    if ($aksi === 'tambah') {
        $kodeInput = strtoupper(trim((string) ($_POST['kode_baju'] ?? '')));
        $kodeBaju = $kodeInput !== '' ? $kodeInput : generateKodeBaju($con, $asalDaerah, $namaBaju);

        if (ambilBajuByKode($con, $kodeBaju) !== null) {
            setFlash('error', 'Kode baju ' . $kodeBaju . ' sudah digunakan. Kosongkan kode untuk generate otomatis.');
            header('Location: ../index.php?page=katalog');
            exit;
        }

        $upload = simpanUploadGambarBaju($_FILES['gambar'] ?? null);
        if (!$upload['ok']) {
            setFlash('error', $upload['message']);
            header('Location: ../index.php?page=katalog');
            exit;
        }

        $ok = tambahBaju($con, [
            'kode_baju' => $kodeBaju,
            'nama_baju' => $namaBaju,
            'asal_daerah' => $asalDaerah,
            'kategori' => $kategori,
            'ukuran' => $ukuran !== '' ? $ukuran : 'All Size',
            'stok_total' => $stokTotal,
            'stok_tersedia' => $stokTotal,
            'harga_sewa' => $hargaSewa,
            'denda_per_hari' => $dendaPerHari,
            'deskripsi' => $deskripsi,
            'gambar' => $upload['path'],
        ]);

        if ($ok) {
            setFlash('success', 'Baju adat "' . $namaBaju . '" (' . $kodeBaju . ') berhasil ditambahkan ke katalog.');
        } else {
            setFlash('error', 'Gagal menambahkan data baju adat.');
        }
        header('Location: ../index.php?page=katalog');
        exit;
    }

    $id = (int) ($_POST['id'] ?? 0);
    $lama = ambilBajuById($con, $id);
    if (!$lama) {
        setFlash('error', 'Data baju adat tidak ditemukan.');
        header('Location: ../index.php?page=katalog');
        exit;
    }

    $sedangDisewa = max(0, (int) $lama['stok_total'] - (int) $lama['stok_tersedia']);
    if ($stokTotal < $sedangDisewa) {
        setFlash('error', 'Stok total tidak boleh lebih kecil dari unit yang sedang disewa (' . $sedangDisewa . ' unit).');
        header('Location: ../index.php?page=katalog&edit=' . $id);
        exit;
    }

    $stokTersediaBaru = $stokTotal - $sedangDisewa;

    $upload = simpanUploadGambarBaju($_FILES['gambar'] ?? null);
    if (!$upload['ok']) {
        setFlash('error', $upload['message']);
        header('Location: ../index.php?page=katalog&edit=' . $id);
        exit;
    }
    $gambarFinal = $upload['path'] !== null ? $upload['path'] : ($lama['gambar'] ?? null);

    $ok = ubahBaju($con, $id, [
        'nama_baju' => $namaBaju,
        'asal_daerah' => $asalDaerah,
        'kategori' => $kategori,
        'ukuran' => $ukuran !== '' ? $ukuran : 'All Size',
        'stok_total' => $stokTotal,
        'stok_tersedia' => $stokTersediaBaru,
        'harga_sewa' => $hargaSewa,
        'denda_per_hari' => $dendaPerHari,
        'deskripsi' => $deskripsi,
        'gambar' => $gambarFinal,
    ]);

    if ($ok) {
        setFlash('success', 'Perubahan pada "' . $namaBaju . '" berhasil disimpan.');
    } else {
        setFlash('error', 'Gagal menyimpan perubahan baju adat.');
    }
    header('Location: ../index.php?page=katalog');
    exit;
}

if ($aksi === 'hapus') {
    $id = (int) ($_POST['id'] ?? 0);
    $baju = ambilBajuById($con, $id);
    if (!$baju) {
        setFlash('error', 'Data baju adat tidak ditemukan.');
        header('Location: ../index.php?page=katalog');
        exit;
    }

    $jumlahTrx = cekBajuDipakaiTransaksi($con, $id);
    if ($jumlahTrx > 0) {
        setFlash('error', 'Baju adat "' . $baju['nama_baju'] . '" tidak dapat dihapus karena tercatat pada ' . $jumlahTrx . ' riwayat transaksi sewa.');
        header('Location: ../index.php?page=katalog');
        exit;
    }

    if (hapusBaju($con, $id)) {
        setFlash('success', 'Baju adat "' . $baju['nama_baju'] . '" berhasil dihapus dari katalog.');
    } else {
        setFlash('error', 'Gagal menghapus baju adat.');
    }
    header('Location: ../index.php?page=katalog');
    exit;
}

header('Location: ../index.php?page=katalog');
exit;

<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../model/model_baju.php';
require_once __DIR__ . '/../model/model_transaksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?page=beranda');
    exit;
}

$aksi = $_POST['aksi'] ?? '';

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    setFlash('error', 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    $customerActions = ['pesan_customer', 'batal_customer', 'upload_bukti_dp', 'upload_bukti_pelunasan', 'terima_customer'];
    $fallback = in_array($aksi, $customerActions, true) ? 'beranda' : 'transaksi';
    header('Location: ../index.php?page=' . $fallback);
    exit;
}

// Aksi khusus Customer: Pesan Baju Adat online
if ($aksi === 'pesan_customer') {
    requireCustomer();

    $bajuId = (int) ($_POST['baju_id'] ?? 0);
    $namaPenyewa = trim((string) ($_POST['nama_penyewa'] ?? ($_SESSION['user']['nama_lengkap'] ?? '')));
    $noHp = trim((string) ($_POST['no_hp'] ?? ($_SESSION['user']['no_hp'] ?? '')));
    $noIdentitas = trim((string) ($_POST['no_identitas'] ?? ($_SESSION['user']['no_identitas'] ?? '')));
    $alamatPenyewa = trim((string) ($_POST['alamat_penyewa'] ?? ($_SESSION['user']['alamat'] ?? '')));
    $metodePengambilan = (($_POST['metode_pengambilan'] ?? 'Ambil di Tempat') === 'Dikirim') ? 'Dikirim' : 'Ambil di Tempat';
    $opsiBayar = (string) ($_POST['opsi_bayar'] ?? 'dp50');
    $ukuranDipilih = trim((string) ($_POST['ukuran_dipilih'] ?? ''));
    $jumlahSewa = (int) ($_POST['jumlah_sewa'] ?? 1);
    $tglSewa = trim((string) ($_POST['tgl_sewa'] ?? date('Y-m-d')));
    $tglRencanaKembali = trim((string) ($_POST['tgl_rencana_kembali'] ?? ''));
    $catatan = trim((string) ($_POST['catatan'] ?? ''));

    if ($bajuId <= 0 || $namaPenyewa === '' || $noHp === '' || $noIdentitas === '' || $jumlahSewa < 1 || $tglSewa === '' || $tglRencanaKembali === '') {
        setFlash('error', 'Lengkapi data penyewa, pilihan baju adat, jumlah unit, dan tanggal sewa terlebih dahulu.');
        header('Location: ../index.php?page=beranda&pesan=' . $bajuId);
        exit;
    }

    if ($metodePengambilan === 'Dikirim' && $alamatPenyewa === '') {
        setFlash('error', 'Alamat pengiriman wajib diisi jika memilih metode Dikirim.');
        header('Location: ../index.php?page=beranda&pesan=' . $bajuId);
        exit;
    }

    $tsMulai = strtotime($tglSewa);
    $tsKembali = strtotime($tglRencanaKembali);
    if ($tsMulai === false || $tsKembali === false || $tsKembali < $tsMulai) {
        setFlash('error', 'Tanggal rencana kembali tidak boleh lebih awal dari tanggal sewa.');
        header('Location: ../index.php?page=beranda&pesan=' . $bajuId);
        exit;
    }

    $lamaSewa = max(1, (int) floor(($tsKembali - $tsMulai) / 86400));
    $baju = ambilBajuById($con, $bajuId);
    $ongkir = $metodePengambilan === 'Dikirim' ? ONGKIR_KIRIM : 0;
    $estimasiTagihan = ($baju ? ((int) $baju['harga_sewa'] * $lamaSewa * $jumlahSewa) : 0) + $ongkir;
    $nominalDp = $opsiBayar === 'lunas' ? $estimasiTagihan : (int) round($estimasiTagihan * 0.5);
    $userId = (int) $_SESSION['user']['id'];

    $uploadBukti = simpanUploadBuktiDp($_FILES['bukti_dp'] ?? null);
    if (!$uploadBukti['ok']) {
        setFlash('error', $uploadBukti['message']);
        header('Location: ../index.php?page=beranda&pesan=' . $bajuId);
        exit;
    }

    $hasil = buatTransaksiSewa($con, [
        'baju_id' => $bajuId,
        'customer_id' => $userId,
        'nama_penyewa' => $namaPenyewa,
        'no_hp' => $noHp,
        'no_identitas' => $noIdentitas,
        'alamat_penyewa' => $alamatPenyewa,
        'metode_pengambilan' => $metodePengambilan,
        'ukuran_dipilih' => $ukuranDipilih,
        'nominal_dp' => $nominalDp,
        'bukti_dp' => $uploadBukti['path'],
        'jumlah_sewa' => $jumlahSewa,
        'tgl_sewa' => $tglSewa,
        'tgl_rencana_kembali' => $tglRencanaKembali,
        'lama_sewa' => $lamaSewa,
        'status_awal' => 'Menunggu Konfirmasi',
        'catatan' => $catatan !== '' ? $catatan : 'Pemesanan online melalui katalog Wastra.',
        'created_by' => $userId,
    ]);

    if ($hasil['ok']) {
        setFlash('success', 'Pesanan ' . $hasil['kode'] . ' berhasil dikirim dan menunggu konfirmasi studio. Stok sudah diamankan untuk Anda.');
        header('Location: ../index.php?page=pesanan_saya');
    } else {
        setFlash('error', $hasil['message']);
        header('Location: ../index.php?page=beranda&pesan=' . $bajuId);
    }
    exit;
}

// Aksi khusus Customer: Upload bukti transfer DP susulan
if ($aksi === 'upload_bukti_dp') {
    requireCustomer();
    $id = (int) ($_POST['transaksi_id'] ?? 0);
    $upload = simpanUploadBuktiDp($_FILES['bukti_dp'] ?? null);
    if (!$upload['ok'] || $upload['path'] === null) {
        setFlash('error', $upload['ok'] ? 'Pilih file gambar bukti transfer terlebih dahulu.' : $upload['message']);
        header('Location: ../index.php?page=pesanan_saya');
        exit;
    }
    $hasil = simpanBuktiDpTransaksi($con, $id, (int) $_SESSION['user']['id'], $upload['path']);
    setFlash($hasil['ok'] ? 'success' : 'error', $hasil['ok'] ? 'Bukti transfer DP berhasil diunggah dan siap diverifikasi admin.' : $hasil['message']);
    header('Location: ../index.php?page=pesanan_saya');
    exit;
}

// Aksi khusus Customer: Ajukan pelunasan sisa bayar (Transfer/QRIS/Tunai)
if ($aksi === 'upload_bukti_pelunasan') {
    requireCustomer();
    $id = (int) ($_POST['transaksi_id'] ?? 0);
    $metodeInput = trim((string) ($_POST['metode_pelunasan'] ?? 'Transfer Bank'));
    $allowedMetode = ['Transfer Bank', 'QRIS', 'Tunai di Studio / COD'];
    $metodePelunasan = in_array($metodeInput, $allowedMetode, true) ? $metodeInput : 'Transfer Bank';

    $upload = simpanUploadBuktiPelunasan($_FILES['bukti_pelunasan'] ?? null);
    if (!$upload['ok']) {
        setFlash('error', $upload['message']);
        header('Location: ../index.php?page=pesanan_saya');
        exit;
    }

    if ($metodePelunasan !== 'Tunai di Studio / COD' && $upload['path'] === null) {
        setFlash('error', 'Unggah gambar bukti transfer atau QRIS terlebih dahulu untuk pelunasan non-tunai.');
        header('Location: ../index.php?page=pesanan_saya');
        exit;
    }

    $hasil = simpanBuktiPelunasanTransaksi($con, $id, (int) $_SESSION['user']['id'], $metodePelunasan, $upload['path']);
    if ($hasil['ok']) {
        $msg = $metodePelunasan === 'Tunai di Studio / COD'
            ? 'Konfirmasi pelunasan tunai di studio / COD tercatat. Admin akan memverifikasi lunas saat pembayaran diterima.'
            : 'Bukti pelunasan (' . $metodePelunasan . ') berhasil dikirim dan menunggu verifikasi lunas oleh admin.';
        setFlash('success', $msg);
    } else {
        setFlash('error', $hasil['message']);
    }
    header('Location: ../index.php?page=pesanan_saya');
    exit;
}

// Aksi khusus Customer: Konfirmasi pesanan sudah diterima
if ($aksi === 'terima_customer') {
    requireCustomer();
    $id = (int) ($_POST['transaksi_id'] ?? 0);
    $hasil = tandaiSudahDiterima($con, $id, (int) $_SESSION['user']['id']);
    setFlash($hasil['ok'] ? 'success' : 'error', $hasil['ok'] ? 'Status penerimaan busana diperbarui menjadi Sudah Diterima.' : $hasil['message']);
    header('Location: ../index.php?page=pesanan_saya');
    exit;
}

// Aksi khusus Customer: Batalkan pesanan sebelum dikonfirmasi
if ($aksi === 'batal_customer') {
    requireCustomer();
    $id = (int) ($_POST['transaksi_id'] ?? 0);
    $hasil = batalkanPesanan($con, $id, (int) $_SESSION['user']['id']);
    if ($hasil['ok']) {
        setFlash('success', 'Pesanan ' . $hasil['kode'] . ' berhasil dibatalkan dan stok baju telah dikembalikan.');
    } else {
        setFlash('error', $hasil['message']);
    }
    header('Location: ../index.php?page=pesanan_saya');
    exit;
}

// Aksi khusus Admin
requireAdmin();

if ($aksi === 'buat_sewa') {
    $bajuId = (int) ($_POST['baju_id'] ?? 0);
    $namaPenyewa = trim((string) ($_POST['nama_penyewa'] ?? ''));
    $noHp = trim((string) ($_POST['no_hp'] ?? ''));
    $noIdentitas = trim((string) ($_POST['no_identitas'] ?? ''));
    $alamatPenyewa = trim((string) ($_POST['alamat_penyewa'] ?? ''));
    $metodePengambilan = (($_POST['metode_pengambilan'] ?? 'Ambil di Tempat') === 'Dikirim') ? 'Dikirim' : 'Ambil di Tempat';
    $nominalDpInput = isset($_POST['nominal_dp']) && $_POST['nominal_dp'] !== '' ? (int) $_POST['nominal_dp'] : null;
    $ukuranDipilih = trim((string) ($_POST['ukuran_dipilih'] ?? ''));
    $jumlahSewa = (int) ($_POST['jumlah_sewa'] ?? 1);
    $tglSewa = trim((string) ($_POST['tgl_sewa'] ?? date('Y-m-d')));
    $tglRencanaKembali = trim((string) ($_POST['tgl_rencana_kembali'] ?? ''));
    $catatan = trim((string) ($_POST['catatan'] ?? ''));

    if ($bajuId <= 0 || $namaPenyewa === '' || $noHp === '' || $noIdentitas === '' || $jumlahSewa < 1 || $tglSewa === '' || $tglRencanaKembali === '') {
        setFlash('error', 'Lengkapi data penyewa, pilihan baju adat, jumlah unit, dan tanggal sewa terlebih dahulu.');
        header('Location: ../index.php?page=transaksi');
        exit;
    }

    if ($metodePengambilan === 'Dikirim' && $alamatPenyewa === '') {
        setFlash('error', 'Alamat pengiriman wajib diisi jika memilih metode Dikirim.');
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

    $payload = [
        'baju_id' => $bajuId,
        'customer_id' => null,
        'nama_penyewa' => $namaPenyewa,
        'no_hp' => $noHp,
        'no_identitas' => $noIdentitas,
        'alamat_penyewa' => $alamatPenyewa,
        'metode_pengambilan' => $metodePengambilan,
        'ukuran_dipilih' => $ukuranDipilih,
        'jumlah_sewa' => $jumlahSewa,
        'tgl_sewa' => $tglSewa,
        'tgl_rencana_kembali' => $tglRencanaKembali,
        'lama_sewa' => $lamaSewa,
        'status_awal' => 'Disewa',
        'catatan' => $catatan,
        'created_by' => (int) ($_SESSION['user']['id'] ?? 1),
    ];
    if ($nominalDpInput !== null) {
        $payload['nominal_dp'] = $nominalDpInput;
    }

    $hasil = buatTransaksiSewa($con, $payload);

    if ($hasil['ok']) {
        setFlash('success', 'Transaksi sewa ' . $hasil['kode'] . ' berhasil dicatat dan stok baju telah diperbarui.');
    } else {
        setFlash('error', $hasil['message']);
    }
    header('Location: ../index.php?page=transaksi');
    exit;
}

if ($aksi === 'konfirmasi') {
    $id = (int) ($_POST['transaksi_id'] ?? 0);
    $hasil = konfirmasiPesanan($con, $id);
    if ($hasil['ok']) {
        setFlash('success', 'Pesanan berhasil dikonfirmasi. Status berubah menjadi Sedang Disewa.');
    } else {
        setFlash('error', $hasil['message']);
    }
    header('Location: ../index.php?page=transaksi');
    exit;
}

if ($aksi === 'kirim_kurir') {
    $id = (int) ($_POST['transaksi_id'] ?? 0);
    $hasil = kirimPesananKurir($con, $id);
    if ($hasil['ok']) {
        setFlash('success', 'Busana ditandai Dalam Pengiriman dengan resi kurir ' . $hasil['resi'] . '.');
    } else {
        setFlash('error', $hasil['message']);
    }
    header('Location: ../index.php?page=transaksi');
    exit;
}

if ($aksi === 'tandai_diterima') {
    $id = (int) ($_POST['transaksi_id'] ?? 0);
    $hasil = tandaiSudahDiterima($con, $id, null);
    setFlash($hasil['ok'] ? 'success' : 'error', $hasil['ok'] ? 'Status serah terima diperbarui menjadi Sudah Diterima.' : $hasil['message']);
    header('Location: ../index.php?page=transaksi');
    exit;
}

if ($aksi === 'lunasi') {
    $id = (int) ($_POST['transaksi_id'] ?? 0);
    $hasil = lunasiPembayaran($con, $id);
    setFlash($hasil['ok'] ? 'success' : 'error', $hasil['ok'] ? 'Sisa pembayaran transaksi telah ditandai Lunas.' : $hasil['message']);
    header('Location: ../index.php?page=transaksi');
    exit;
}

if ($aksi === 'tolak') {
    $id = (int) ($_POST['transaksi_id'] ?? 0);
    $hasil = batalkanPesanan($con, $id, null);
    if ($hasil['ok']) {
        setFlash('success', 'Pesanan ' . $hasil['kode'] . ' dibatalkan dan stok baju telah dipulihkan.');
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
        setFlash('success', 'Pengembalian ' . $hasil['kode'] . ' selesai dicatat (Lunas).' . $infoDenda . ' Total bayar: ' . formatRupiah($hasil['total_bayar']) . ' (pelunasan: ' . formatRupiah($hasil['sisa_pelunasan']) . ').');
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

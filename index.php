<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/model/model_baju.php';
require_once __DIR__ . '/model/model_transaksi.php';

$defaultPage = isAdmin() ? 'dashboard' : 'beranda';
$page = $_GET['page'] ?? $defaultPage;
$allowedPages = ['beranda', 'login', 'register', 'pesanan_saya', 'dashboard', 'katalog', 'transaksi', 'struk', 'laporan'];
if (!in_array($page, $allowedPages, true)) {
    $page = $defaultPage;
}

if (($page === 'login' || $page === 'register') && isLoggedIn()) {
    header('Location: index.php?page=' . (isAdmin() ? 'dashboard' : 'beranda'));
    exit;
}

if (in_array($page, ['dashboard', 'katalog', 'transaksi', 'laporan'], true)) {
    requireAdmin();
} elseif ($page === 'pesanan_saya') {
    requireCustomer();
} elseif ($page === 'struk') {
    requireLogin();
}

$flash = getFlash();
$csrfToken = getCsrfToken();

switch ($page) {
    case 'beranda':
        $pageTitle = 'Wastra | Katalog & Penyewaan Baju Adat Nusantara';
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $filterKategori = trim((string) ($_GET['kategori'] ?? ''));
        $daftarBaju = ambilSemuaBaju($con, $keyword, $filterKategori);
        $pesanBajuId = isset($_GET['pesan']) ? (int) $_GET['pesan'] : 0;
        $bajuDipilih = $pesanBajuId > 0 ? ambilBajuById($con, $pesanBajuId) : null;
        require __DIR__ . '/view/layout/public_header.php';
        require __DIR__ . '/view/public/beranda.php';
        require __DIR__ . '/view/layout/public_footer.php';
        break;

    case 'pesanan_saya':
        $pageTitle = 'Pesanan Saya | Wastra';
        $pesananSaya = ambilTransaksiByCustomer($con, (int) $_SESSION['user']['id']);
        $lunasiId = isset($_GET['lunasi']) ? (int) $_GET['lunasi'] : 0;
        $trxLunasi = $lunasiId > 0 ? ambilTransaksiById($con, $lunasiId) : null;
        if (
            !$trxLunasi
            || (int) ($trxLunasi['customer_id'] ?? 0) !== (int) $_SESSION['user']['id']
            || (int) ($trxLunasi['sisa_bayar'] ?? 0) <= 0
            || !in_array($trxLunasi['status'], ['Menunggu Konfirmasi', 'Disewa'], true)
        ) {
            $trxLunasi = null;
        }
        require __DIR__ . '/view/layout/public_header.php';
        require __DIR__ . '/view/customer/pesanan.php';
        require __DIR__ . '/view/layout/public_footer.php';
        break;

    case 'login':
        $pageTitle = 'Masuk Akun | Wastra';
        $pesanBajuId = isset($_GET['pesan']) ? (int) $_GET['pesan'] : 0;
        require __DIR__ . '/view/auth/login.php';
        break;

    case 'register':
        $pageTitle = 'Daftar Penyewa | Wastra';
        $pesanBajuId = isset($_GET['pesan']) ? (int) $_GET['pesan'] : 0;
        require __DIR__ . '/view/auth/register.php';
        break;

    case 'dashboard':
        $pageTitle = 'Ringkasan Studio | Wastra';
        $ringkasanBaju = ringkasanBaju($con);
        $ringkasanTrx = ringkasanTransaksi($con);
        $transaksiAktif = ambilSemuaTransaksi($con, 'Disewa');
        $pesananMenunggu = ambilSemuaTransaksi($con, 'Menunggu Konfirmasi');
        $bajuPopuler = ambilSemuaBaju($con);
        require __DIR__ . '/view/layout/header.php';
        require __DIR__ . '/view/dashboard/index.php';
        require __DIR__ . '/view/layout/footer.php';
        break;

    case 'katalog':
        $pageTitle = 'Katalog Baju Adat | Wastra';
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $filterKategori = trim((string) ($_GET['kategori'] ?? ''));
        $showTambahBaju = isset($_GET['tambah']) && $_GET['tambah'] === '1';
        $editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
        $bajuEdit = $editId > 0 ? ambilBajuById($con, $editId) : null;
        if ($editId > 0 && !$bajuEdit) {
            $flash = ['type' => 'error', 'message' => 'Data baju adat yang hendak diubah tidak ditemukan.'];
        }
        $daftarBaju = ambilSemuaBaju($con, $keyword, $filterKategori);
        require __DIR__ . '/view/layout/header.php';
        require __DIR__ . '/view/katalog/index.php';
        require __DIR__ . '/view/layout/footer.php';
        break;

    case 'transaksi':
        $pageTitle = 'Transaksi Penyewaan | Wastra';
        $statusFilter = trim((string) ($_GET['status'] ?? ''));
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $showTambahSewa = isset($_GET['tambah']) && $_GET['tambah'] === '1';
        $kembaliId = isset($_GET['kembali']) ? (int) $_GET['kembali'] : 0;
        $trxKembali = $kembaliId > 0 ? ambilTransaksiById($con, $kembaliId) : null;
        if (!$trxKembali || $trxKembali['status'] !== 'Disewa') {
            $trxKembali = null;
        }
        $tglKembaliPreview = trim((string) ($_GET['tgl_kembali'] ?? date('Y-m-d')));
        if (strtotime($tglKembaliPreview) === false) {
            $tglKembaliPreview = date('Y-m-d');
        }
        $bajuTersedia = ambilBajuTersedia($con);
        $daftarTransaksi = ambilSemuaTransaksi($con, $statusFilter, $keyword);
        require __DIR__ . '/view/layout/header.php';
        require __DIR__ . '/view/transaksi/index.php';
        require __DIR__ . '/view/layout/footer.php';
        break;

    case 'struk':
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $trx = $id > 0 ? ambilTransaksiById($con, $id) : null;
        if (!$trx) {
            setFlash('error', 'Nota transaksi tidak ditemukan.');
            header('Location: index.php?page=' . (isAdmin() ? 'transaksi' : 'pesanan_saya'));
            exit;
        }
        if (isCustomer() && (int) ($trx['customer_id'] ?? 0) !== (int) $_SESSION['user']['id']) {
            setFlash('error', 'Anda tidak memiliki akses ke nota transaksi tersebut.');
            header('Location: index.php?page=pesanan_saya');
            exit;
        }
        $pageTitle = 'Nota ' . $trx['kode_transaksi'] . ' | Wastra';
        require __DIR__ . '/view/transaksi/struk.php';
        break;

    case 'laporan':
        $pageTitle = 'Laporan Penyewaan | Wastra';
        $dari = trim((string) ($_GET['dari'] ?? date('Y-m-01')));
        $sampai = trim((string) ($_GET['sampai'] ?? date('Y-m-t')));
        $statusFilter = trim((string) ($_GET['status'] ?? ''));
        if (strtotime($dari) === false) {
            $dari = date('Y-m-01');
        }
        if (strtotime($sampai) === false) {
            $sampai = date('Y-m-t');
        }
        $laporanRows = ambilLaporanTransaksi($con, $dari, $sampai, $statusFilter);
        if (($_GET['export'] ?? '') === 'csv') {
            header('Content-Type: text/csv; charset=UTF-8');
            header('Content-Disposition: attachment; filename="laporan-wastra-' . $dari . '-sd-' . $sampai . '.csv"');
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode Transaksi', 'Tanggal Sewa', 'Rencana Kembali', 'Nama Penyewa', 'No HP', 'Metode Pengambilan', 'No Resi', 'Baju Adat', 'Ukuran', 'Jumlah', 'Lama (Hari)', 'Biaya Sewa', 'Ongkir', 'Denda', 'Total Tagihan', 'DP Dibayar', 'Sisa Bayar', 'Status Bayar', 'Status Sewa'], ',', '"', '\\');
            foreach ($laporanRows as $r) {
                fputcsv($out, [
                    $r['kode_transaksi'],
                    $r['tgl_sewa'],
                    $r['tgl_rencana_kembali'],
                    $r['nama_penyewa'],
                    $r['no_hp'],
                    $r['metode_pengambilan'] ?? 'Ambil di Tempat',
                    $r['no_resi'] ?? '-',
                    $r['nama_baju'],
                    $r['ukuran_dipilih'] ?? 'All Size',
                    (int) $r['jumlah_sewa'],
                    (int) $r['lama_sewa'],
                    (int) $r['total_biaya_sewa'],
                    (int) ($r['ongkir'] ?? 0),
                    (int) $r['total_denda'],
                    (int) $r['total_bayar'],
                    (int) ($r['nominal_dp'] ?? 0),
                    (int) ($r['sisa_bayar'] ?? 0),
                    $r['status_pembayaran'] ?? 'DP Dibayar',
                    $r['status'],
                ], ',', '"', '\\');
            }
            fclose($out);
            mysqli_close($con);
            exit;
        }
        $totalSewaLaporan = 0;
        $totalDendaLaporan = 0;
        $totalBayarLaporan = 0;
        $totalUnitLaporan = 0;
        foreach ($laporanRows as $r) {
            $totalSewaLaporan += (int) $r['total_biaya_sewa'];
            $totalDendaLaporan += (int) $r['total_denda'];
            $totalBayarLaporan += (int) $r['total_bayar'];
            $totalUnitLaporan += (int) $r['jumlah_sewa'];
        }
        require __DIR__ . '/view/layout/header.php';
        require __DIR__ . '/view/laporan/index.php';
        require __DIR__ . '/view/layout/footer.php';
        break;
}

mysqli_close($con);

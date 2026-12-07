<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/model/model_baju.php';
require_once __DIR__ . '/model/model_transaksi.php';

$page = $_GET['page'] ?? (isLoggedIn() ? 'dashboard' : 'login');
$allowedPages = ['login', 'dashboard', 'katalog', 'transaksi', 'struk', 'laporan'];
if (!in_array($page, $allowedPages, true)) {
    $page = isLoggedIn() ? 'dashboard' : 'login';
}

if ($page === 'login' && isLoggedIn()) {
    header('Location: index.php?page=dashboard');
    exit;
}

if ($page !== 'login') {
    requireLogin();
}

$flash = getFlash();
$csrfToken = getCsrfToken();

switch ($page) {
    case 'login':
        $pageTitle = 'Masuk Panel Admin | Wastra';
        require __DIR__ . '/view/auth/login.php';
        break;

    case 'dashboard':
        $pageTitle = 'Ringkasan Studio | Wastra';
        $ringkasanBaju = ringkasanBaju($con);
        $ringkasanTrx = ringkasanTransaksi($con);
        $transaksiAktif = ambilSemuaTransaksi($con, 'Disewa');
        $bajuPopuler = ambilSemuaBaju($con);
        require __DIR__ . '/view/layout/header.php';
        require __DIR__ . '/view/dashboard/index.php';
        require __DIR__ . '/view/layout/footer.php';
        break;

    case 'katalog':
        $pageTitle = 'Katalog Baju Adat | Wastra';
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $filterKategori = trim((string) ($_GET['kategori'] ?? ''));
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
            header('Location: index.php?page=transaksi');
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

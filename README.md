# Wastra: Sistem Informasi Penyewaan Baju Adat Berbasis Web

Aplikasi web untuk mengelola katalog baju adat Nusantara, transaksi penyewaan dan pengembalian, perhitungan denda keterlambatan otomatis, cetak nota, serta laporan pendapatan. Dibangun dengan PHP prosedural berpola MVC, HTML, CSS, JavaScript ringan, dan database MySQL/MariaDB.

**Pengembang:** Andra Dwi Okta Ramadhan (231011402927)  
**Mata Kuliah:** Pemrograman Web 2

## Fitur Utama

- **Autentikasi Admin:** Halaman login dengan `password_hash()` (bcrypt), session PHP, dan proteksi CSRF pada seluruh formulir POST.
- **Ringkasan Studio (Dashboard):** Menampilkan jumlah jenis busana, unit siap sewa, transaksi aktif (termasuk penanda keterlambatan), dan total nilai transaksi langsung dari database.
- **Katalog Baju Adat (CRUD):** Tambah, cari, filter kategori, ubah, dan hapus baju adat dengan pembuatan kode otomatis serta validasi agar baju yang masih tercatat di transaksi tidak terhapus sembarangan.
- **Penyewaan & Pengembalian:** Pemotongan stok otomatis saat sewa dicatat, kalkulator estimasi biaya di browser + perhitungan resmi di server, modal proses pengembalian dengan hitung denda harian otomatis, serta pengembalian stok atomik.
- **Nota & Laporan Cetak:** Halaman nota penyewaan (`page=struk`) dan laporan pendapatan per rentang tanggal (`page=laporan`) yang mendukung cetak langsung (`@media print`).

## Struktur Folder (MVC)

```text
SewaBajuAdat/
├── index.php                     # Front controller & routing halaman
├── DESIGN.md                     # Dokumen arah visual Nusantara
├── config/
│   └── koneksi.php               # Koneksi MySQLi & helper keamanan/format
├── database/
│   └── db_sewa_baju_adat.sql     # Skema 3 tabel & data awal
├── model/
│   ├── model_auth.php            # Query autentikasi
│   ├── model_baju.php            # Query CRUD katalog baju adat
│   └── model_transaksi.php       # Query transaksi, stok atomik, & laporan
├── controller/
│   ├── ctrl_auth.php             # Proses login & logout
│   ├── ctrl_baju.php             # Proses tambah, ubah, & hapus baju
│   └── ctrl_transaksi.php        # Proses sewa, pengembalian, & hapus transaksi
├── view/
│   ├── layout/                   # Header sidebar responsif & footer
│   ├── auth/login.php            # Halaman login admin
│   ├── dashboard/index.php       # Ringkasan studio
│   ├── katalog/index.php         # Manajemen katalog baju adat
│   ├── transaksi/index.php       # Manajemen sewa & modal pengembalian
│   ├── transaksi/struk.php       # Nota cetak penyewaan
│   └── laporan/index.php         # Laporan periode & pendapatan
└── assets/
    ├── css/style.css             # Stylesheet Nusantara responsif
    └── js/app.js                 # Drawer mobile, estimasi biaya, & modal denda
```

## Cara Menjalankan di Lokal (XAMPP)

1. Simpan folder proyek di `C:\xampp\htdocs\Pemweb2\SewaBajuAdat`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Impor file `database/db_sewa_baju_adat.sql` melalui phpMyAdmin atau perintah CLI MySQL.
4. Buka di browser: `http://localhost/Pemweb2/SewaBajuAdat/`
5. Masuk menggunakan akun bawaan:
   - Username: `admin`
   - Kata sandi: `admin123`

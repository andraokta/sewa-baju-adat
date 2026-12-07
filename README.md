# Wastra: Sistem Informasi Penyewaan Baju Adat Berbasis Web

Aplikasi web multi-role (**Penyewa / Customer** dan **Pengelola / Admin**) untuk katalog baju adat Nusantara, pemesanan online, transaksi penyewaan dan pengembalian, perhitungan denda keterlambatan otomatis, cetak nota, serta laporan pendapatan. Dibangun dengan PHP prosedural berpola MVC, HTML, CSS, JavaScript ringan, dan database MySQL/MariaDB.

**Pengembang:** Andra Dwi Okta Ramadhan (231011402927)  
**Mata Kuliah:** Pemrograman Web 2  
**Demo Live:** https://andraokta.xyz

## Akses Demo Online

Aplikasi dapat langsung dibuka melalui tautan publik berikut:

- **Website Live:** https://andraokta.xyz
- **Akun Penyewa (Customer):** username `nadia`, kata sandi `customer123` (atau daftar akun baru melalui menu **Daftar Penyewa**)
- **Akun Pengelola (Admin):** username `admin`, kata sandi `admin123`

## Fitur Utama

### Sisi Pengunjung & Penyewa (Customer)
- **Beranda / Katalog Publik:** Jelajahi koleksi baju adat Nusantara, filter kategori dan asal daerah, cek ketersediaan stok, tarif harian, dan denda keterlambatan tanpa harus login.
- **Registrasi & Login Penyewa:** Pendaftaran akun penyewa baru dengan `password_hash()` (bcrypt) dan proteksi CSRF.
- **Pesan Baju Adat Online:** Formulir pemesanan dengan kalkulator estimasi biaya otomatis; stok langsung diamankan dengan status `Menunggu Konfirmasi`.
- **Pesanan Saya & Cetak Nota:** Pantau status pesanan (`Menunggu Konfirmasi`, `Sedang Disewa`, `Terlambat`, `Dikembalikan`, `Dibatalkan`), batalkan pesanan yang belum dikonfirmasi, dan cetak nota bukti sewa.

### Sisi Pengelola (Admin)
- **Ringkasan Studio (Dashboard):** Menampilkan jumlah jenis busana, unit siap sewa, notifikasi pesanan online masuk, transaksi aktif, dan total nilai transaksi langsung dari database.
- **Katalog Baju Adat (CRUD):** Tampilan tabel lebar penuh yang lega dengan modal tambah baju, panel ubah 2/3 kolom, pencarian/filter, generate kode otomatis, dan validasi penghapusan.
- **Penyewaan & Pengembalian:** Konfirmasi atau tolak pesanan online dari customer, catat penyewaan di tempat melalui modal, proses pengembalian dengan hitung denda harian otomatis, serta pemulihan stok atomik.
- **Nota & Laporan Cetak:** Halaman nota penyewaan (`page=struk`) dan laporan pendapatan per rentang tanggal (`page=laporan`) yang siap cetak (`@media print`).

## Cara Menjalankan di Lokal (XAMPP)

1. Simpan folder proyek di `C:\xampp\htdocs\Pemweb2\SewaBajuAdat`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Impor file `database/db_sewa_baju_adat.sql` melalui phpMyAdmin atau CLI MySQL.
4. Buka di browser: `http://localhost/Pemweb2/SewaBajuAdat/`
5. Akun bawaan untuk uji coba:
   - **Penyewa (Customer):** username `nadia`, kata sandi `customer123` (atau daftar akun baru lewat tombol **Daftar Penyewa**)
   - **Pengelola (Admin):** username `admin`, kata sandi `admin123`

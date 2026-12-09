# Wastra: Sistem Informasi Penyewaan Baju Adat Berbasis Web

Aplikasi web multi-role (**Penyewa / Customer** dan **Pengelola / Admin**) untuk katalog busana adat Nusantara, pemesanan online dengan pilihan ukuran dinamis, DP 50% atau lunas 100%, pilihan ambil di tempat atau kirim kurir (resi otomatis), pengembalian beserta hitung denda otomatis, cetak nota, serta laporan keuangan dan ekspor CSV (Excel). Dibangun dengan PHP Native berpola MVC, HTML, CSS, JavaScript ringan, dan database MySQL/MariaDB.

**Pengembang:** Andra Dwi Okta Ramadhan (231011402927)  
**Mata Kuliah:** Pemrograman Web 2  
**Demo Live:** https://andraokta.xyz  
**Kompatibilitas:** PHP 7.0 s.d. PHP 8.5 + MySQL / MariaDB (XAMPP)

## Akun Demo Bawaan

- **Penyewa (Customer):** username `nadia`, kata sandi `customer123` (atau daftar akun baru lewat tombol **Daftar Penyewa**)
- **Pengelola (Admin):** username `admin`, kata sandi `admin123`

## Fitur Utama

### Sisi Pengunjung & Penyewa (Customer)
- **Katalog Baju Adat Bergambar:** 8 koleksi busana adat Nusantara lengkap dengan foto studio manekin seragam, daerah asal, kategori, pilihan ukuran, stok real-time, dan tarif harian.
- **Pesan Online + Pilih Ukuran + DP + Pengiriman:** Dropdown ukuran dinamis menyesuaikan busana yang dipilih, opsi **Ambil di Tempat (Gratis)** atau **Dikirim (+ Rp 25.000)**, opsi **DP 50%** atau **Bayar Lunas 100%**, serta metode bayar (`Transfer BCA`, `QRIS`, `Tunai`) dengan kode referensi otomatis.
- **Pesanan Saya & Pelunasan Online:** Pantau status pesanan, lunasi sisa DP langsung via modal **Lunasi Sisa**, batalkan pesanan yang belum disetujui, dan cetak nota resmi.

### Sisi Pengelola (Admin)
- **Ringkasan Studio (Dashboard):** Statistik total koleksi, unit siap sewa, pesanan masuk, transaksi aktif, keterlambatan, dan pendapatan.
- **Katalog Baju Adat (CRUD + Upload Foto):** Tambah, ubah, hapus busana, upload foto JPG/PNG/WEBP (maks 2 MB), generate kode baju otomatis, serta pengelolaan variasi ukuran.
- **Alur Transaksi 3 Langkah:** Klik **Setujui** (otomatis menerbitkan nomor resi kurir `KRR-...` jika dikirim), pantau penyewaan aktif beserta estimasi denda berjalan, lalu klik **Selesai / Kembali** untuk otomatis menghitung denda keterlambatan, melunasi sisa bayar, dan memulihkan stok.
- **Nota & Laporan Keuangan:** Cetak nota penyewaan (`page=struk`), filter laporan per rentang tanggal (`page=laporan`), cetak laporan, dan **Unduh CSV (Excel)** langsung dari PHP.

## Cara Menjalankan di Lokal (XAMPP)

1. Ekstrak folder `SewaBajuAdat` ke dalam `C:\xampp\htdocs\` (atau `C:\xampp\htdocs\Pemweb2\SewaBajuAdat`).
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, lalu impor file `database/db_sewa_baju_adat.sql` (database `db_sewa_baju_adat` beserta data contoh otomatis terbuat).
4. Buka di browser: `http://localhost/SewaBajuAdat/` (atau `http://localhost/Pemweb2/SewaBajuAdat/` sesuai lokasi ekstrak).
5. Konfigurasi koneksi bawaan di `config/koneksi.php` otomatis memakai `host=localhost`, `user=root`, `password=""`, `db=db_sewa_baju_adat`.

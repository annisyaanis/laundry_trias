# TRIAS LAUNDRY — Sistem Informasi Laundry Berbasis Web

Aplikasi **Sistem Informasi Laundry (Trias Laundry)** berbasis web yang dibangun menggunakan framework **Laravel** dan database **MySQL**. Aplikasi ini mengelola alur operasional layanan laundry secara menyeluruh, mulai dari registrasi dan pemesanan antar-jemput oleh pelanggan, penimbangan cucian di kasir, pembaruan status pengerjaan, pembayaran, pencetakan nota, hingga laporan rekapitulasi pendapatan.

---

## Identitas Proyek

* **Nama Aplikasi:** Trias Laundry
* **Alamat Deploy:** https://laundrytrias.free.nf/ (InfinityFree)
* **Repository GitHub:** https://github.com/annisyaanis/laundry_trias
* **Mata Kuliah:** Pemrograman Web Lanjutan
* **Kelompok:** Kelompok 1
* **Anggota Kelompok:**
  * Annisya Anggraini (2024220004)
  * Aldo Prasetia     (2024220005)
  * Anggi Syahputri   (2024220006)
  * Suwita            (2024220011)

---

## Akun Contoh Login sebagai pelanggan

* **Username:** `annisya13`
* **Password:** `Nisa13`

---

## Fitur Utama

* **Autentikasi & Pembatasan Role (`Admin` & `Pelanggan`):** Login, registrasi pelanggan dengan pengalihan otomatis ke portal pelanggan, logout dengan pengalihan ke halaman landing, *password hashing*, proteksi CSRF, serta pembatasan hak akses halaman menggunakan `RoleMiddleware`.
* **Halaman Publik (Landing Page):** Informasi daftar layanan dan tarif, alur pemesanan, serta fitur cek status pesanan berdasarkan kode pesanan tanpa perlu login.
* **Portal Pelanggan:** Beranda pelanggan, pengajuan permintaan jemput/pesanan laundry dengan pilihan tanggal manual, pemantauan status cucian, serta pengaturan profil akun (nama, nomor HP, alamat, password, dan unggah foto profil dengan pratinjau).
* **Dashboard Admin:** Ringkasan jumlah pesanan berdasarkan status (`Menunggu`, `Diproses`, `Selesai`, `Diambil`) dan total pendapatan, visualisasi grafik status pesanan serta pendapatan menggunakan **Chart.js**, serta tabel 5 pesanan terbaru.
* **Manajemen Data (CRUD):** Pengelolaan data pelanggan (berbasis primary key `id_user`), layanan dan harga, serta data transaksi tersimpan di database MySQL dengan fitur pencarian, validasi *server-side*, dan pop-up konfirmasi.
* **Kasir, Pembayaran & Nota:** Penimbangan cucian dari pesanan pelanggan maupun transaksi langsung, pilihan metode pembayaran (`Tunai`, `Transfer`, `QRIS`), cetak nota, serta laporan pendapatan berdasarkan rentang tanggal dengan tampilan cetak tabel berwarna putih bersih.
* **Mode Terang/Gelap & Responsif Mobile:** Mendukung tema terang/gelap yang tersinkronisasi serta tata letak responsif di layar ponsel maupun desktop.

---

## Kebutuhan Sistem

* **PHP:** >= 8.2
* **Composer:** Versi terbaru
* **Database:** MySQL / MariaDB
* **Web Server / Environment Lokal:** Laragon (Apache/Nginx + MySQL)
* **Hosting Production:** InfinityFree (PHP & MySQL)
* **Browser:** Google Chrome, Microsoft Edge, atau Firefox versi terbaru

---

## Cara Instalasi

### 1. Instalasi di Lokal (Laragon)

1. Pastikan layanan **Apache** dan **MySQL** pada **Laragon** sudah dijalankan.
2. Buat database baru di MySQL / phpMyAdmin (misalnya `trias_laundry`).

### 2. Clone / Siapkan Proyek di Folder Laragon

Buka terminal di direktori `www` Laragon, lalu jalankan:

```bash
git clone [https://github.com/annisyaanis/laundry_trias](https://github.com/annisyaanis/laundry_trias)
cd laundry_trias

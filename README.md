# TRIAS LAUNDRY — Sistem Informasi Laundry Berbasis Web

Aplikasi **Sistem Informasi Laundry (Trias Laundry)** berbasis web yang dibangun menggunakan framework **Laravel** dan database **MySQL**. Aplikasi ini mengelola alur operasional layanan laundry secara menyeluruh, mulai dari registrasi dan pemesanan antar-jemput oleh pelanggan, penimbangan cucian di kasir, pembaruan status pengerjaan, pembayaran, pencetakan nota, hingga laporan rekapitulasi pendapatan.

---

## Identitas Proyek

* **Nama Aplikasi:** Trias Laundry
* **Alamat Deploy:** `https://triaslaundry.free.je` (InfinityFree)
* **Repository GitHub:** `https://github.com/annisyaanis/laundry_trias.git`
* **Mata Kuliah:** Pemrograman Web Lanjutan
* **Kelompok:** Kelompok 1
* **Anggota Kelompok:**
  * **Annisya Anggraini** (`2024220004`)
  * **Aldo Prasetia** (`2024220005`)
  * **Anggi Syahputri** (`2024220006`)
  * **Suwita** (`2024220011`)

---

## Fitur Utama

* **Autentikasi & Pembatasan Role (`Admin` & `Pelanggan`):** Login, registrasi pelanggan, logout, *password hashing*, proteksi CSRF, serta pembatasan hak akses halaman menggunakan `RoleMiddleware`.
* **Halaman Publik (Landing Page):** Informasi daftar layanan & tarif, alur pemesanan, serta fitur cek status pesanan berdasarkan kode pesanan tanpa perlu login.
* **Portal Pelanggan:** Beranda pelanggan, pengajuan permintaan jemput/pesanan laundry dengan pilihan tanggal manual, pemantauan status cucian, dan pengaturan profil akun.
* **Dashboard Admin:** Statistik ringkasan status pesanan dan total pendapatan, visualisasi grafik status & pendapatan (Chart.js), serta daftar 5 pesanan terbaru.
* **Manajemen Data (CRUD):** Pengelolaan data pelanggan, layanan & harga, serta data transaksi tersimpan di database MySQL dengan fitur pencarian, filter, validasi server-side, dan pop-up konfirmasi.
* **Kasir, Pembayaran & Nota:** Penimbangan cucian dari pesanan pelanggan maupun transaksi langsung, pilihan metode pembayaran (`Tunai`, `Transfer`, `QRIS`), cetak nota, dan laporan pendapatan berdasarkan rentang tanggal.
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

1. **Clone / Siapkan Proyek di Folder Laragon**
   ```bash
   git clone [https://github.com/annisyaanis/laundry_trias.git](https://github.com/annisyaanis/laundry_trias.git)
   cd laundry_trias
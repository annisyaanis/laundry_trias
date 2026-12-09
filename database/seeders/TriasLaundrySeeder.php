<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;

class TriasLaundrySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'nama' => 'Admin Kasir Trias',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Sudirman No. 12',
            'created_at' => now(),
        ]);

        $siti = User::create([
            'nama' => 'Siti Aminah',
            'username' => 'siti',
            'password' => Hash::make('siti123'),
            'role' => 'pelanggan',
            'no_hp' => '082198765432',
            'alamat' => 'Jl. Angkatan 45 No. 8',
            'created_at' => now(),
        ]);

        $budi = User::create([
            'nama' => 'Budi Santoso',
            'username' => 'budi',
            'password' => Hash::make('budi123'),
            'role' => 'pelanggan',
            'no_hp' => '085211223344',
            'alamat' => 'Perumnas Griya Blok B2',
            'created_at' => now(),
        ]);

        $l1 = Layanan::create([
            'nama_layanan' => 'Cuci Setrika',
            'satuan' => 'kg',
            'harga' => 7000,
            'estimasi_jam' => 48,
            'status_aktif' => 1,
        ]);

        $l2 = Layanan::create([
            'nama_layanan' => 'Cuci Kering',
            'satuan' => 'kg',
            'harga' => 5000,
            'estimasi_jam' => 24,
            'status_aktif' => 1,
        ]);

        $l3 = Layanan::create([
            'nama_layanan' => 'Setrika Saja',
            'satuan' => 'kg',
            'harga' => 4000,
            'estimasi_jam' => 24,
            'status_aktif' => 1,
        ]);

        $l4 = Layanan::create([
            'nama_layanan' => 'Lainnya',
            'satuan' => 'pcs',
            'harga' => 25000,
            'estimasi_jam' => 72,
            'status_aktif' => 1,
        ]);

        $p1 = Pesanan::create([
            'kode_pesanan' => 'CS4829',
            'id_user' => $siti->id_user,
            'tgl_pesan' => now()->subDays(2),
            'tgl_selesai' => now()->subDay(),
            'tgl_diambil' => now()->subDay(),
            'status' => 'diambil',
            'total_harga' => 46000,
            'catatan' => 'Pisahkan pakaian putih',
        ]);

        DetailPesanan::create([
            'id_pesanan' => $p1->id_pesanan,
            'id_layanan' => $l1->id_layanan,
            'jumlah' => 3,
            'harga' => 7000,
            'total_harga' => 21000,
        ]);

        DetailPesanan::create([
            'id_pesanan' => $p1->id_pesanan,
            'id_layanan' => $l4->id_layanan,
            'jumlah' => 1,
            'harga' => 25000,
            'total_harga' => 25000,
        ]);

        Pembayaran::create([
            'id_pesanan' => $p1->id_pesanan,
            'id_user' => $admin->id_user,
            'tgl_bayar' => now()->subDay(),
            'metode' => 'tunai',
            'total_harga' => 46000,
        ]);

        $p2 = Pesanan::create([
            'kode_pesanan' => 'CS7391',
            'id_user' => $budi->id_user,
            'tgl_pesan' => now(),
            'status' => 'menunggu',
            'total_harga' => 0,
            'catatan' => 'Parfum lavender',
        ]);

        DetailPesanan::create([
            'id_pesanan' => $p2->id_pesanan,
            'id_layanan' => $l1->id_layanan,
            'jumlah' => 0,
            'harga' => 7000,
            'total_harga' => 0,
        ]);
    }
}
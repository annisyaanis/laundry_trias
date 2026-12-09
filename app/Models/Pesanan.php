<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    public $timestamps = false;

    protected $fillable = [
        'kode_pesanan', 'id_user', 'tgl_pesan', 'tgl_selesai',
        'tgl_diambil', 'status', 'total_harga', 'catatan'
    ];

    public static function generateKode(int $idLayananPertama): string
    {
        $layanan = Layanan::find($idLayananPertama);
        $nama = strtolower($layanan->nama_layanan ?? '');

        if (str_contains($nama, 'cuci') && str_contains($nama, 'setrika')) {
            $prefix = 'CS';
        } elseif (str_contains($nama, 'setrika')) {
            $prefix = 'S';
        } elseif (str_contains($nama, 'bed')) {
            $prefix = 'BC';
        } elseif (str_contains($nama, 'cuci')) {
            $prefix = 'C';
        } else {
            $prefix = 'L';
        }

        do {
            $randomNumber = str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
            $kode = $prefix . $randomNumber;
        } while (self::where('kode_pesanan', $kode)->exists());

        return $kode;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function details()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }
}
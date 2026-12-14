<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Layanan;

class BerandaController extends Controller
{
    public function index()
    {
        $layanan = Layanan::where('status_aktif', 1)->get();
        return view('portal_pelanggan.beranda', compact('layanan'));
    }
}

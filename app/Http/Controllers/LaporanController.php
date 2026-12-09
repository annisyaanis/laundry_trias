<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->dari ?? now()->startOfMonth()->toDateString();
        $sampai = $request->sampai ?? now()->toDateString();

        $laporan = Pembayaran::with(['pesanan.user'])
            ->whereDate('tgl_bayar', '>=', $dari)
            ->whereDate('tgl_bayar', '<=', $sampai)
            ->orderBy('tgl_bayar', 'desc')
            ->get();

        $jumlahPesanan = $laporan->count();
        $totalPendapatan = $laporan->sum('total_harga');

        return view('laporan.index', compact('laporan', 'dari', 'sampai', 'jumlahPesanan', 'totalPendapatan'));
    }
}
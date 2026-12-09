<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        $menunggu = Pesanan::where('status', 'menunggu')->count();
        $diproses = Pesanan::where('status', 'diproses')->count();
        $selesai = Pesanan::where('status', 'selesai')->count();
        $diambil = Pesanan::where('status', 'diambil')->count();
        $pendapatan = Pembayaran::sum('total_harga');

        // 5 pesanan terakhir
        $pesananTerbaru = Pesanan::with(['user', 'pembayaran'])
            ->orderBy('id_pesanan', 'desc')
            ->limit(5)
            ->get();

        // Data pendapatan per tanggal (7 tanggal pembayaran terakhir) untuk grafik
        $riwayatBayar = Pembayaran::selectRaw('DATE(tgl_bayar) as tanggal, SUM(total_harga) as total')
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'asc')
            ->limit(7)
            ->get();

        $chartTanggal = $riwayatBayar->pluck('tanggal')->map(
            fn($tgl) => \Carbon\Carbon::parse($tgl)->format('d/m')
        );
        $chartPendapatan = $riwayatBayar->pluck('total')->map(fn($val) => (float) $val);

        return view('dashboard.index', compact(
            'menunggu',
            'diproses',
            'selesai',
            'diambil',
            'pendapatan',
            'pesananTerbaru',
            'chartTanggal',
            'chartPendapatan'
        ));
    }
}
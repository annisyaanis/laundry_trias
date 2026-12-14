<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $pesananModel = new Pesanan();
        $tablePesanan = $pesananModel->getTable();
        $pkPesanan = $pesananModel->getKeyName() ?: 'id_pesanan';

        $rows = DB::table($tablePesanan)->get();

        $statusCounts = [];
        foreach ($rows as $row) {
            $rawStatus = $row->status ?? '';
            $key = strtolower(trim((string) $rawStatus));
            if ($key === '') {
                $key = 'kosong';
            }
            $statusCounts[$key] = ($statusCounts[$key] ?? 0) + 1;
        }

        $menunggu = (int) ($statusCounts['menunggu'] ?? $statusCounts['pending'] ?? 0);
        $diproses = (int) ($statusCounts['diproses'] ?? $statusCounts['proses'] ?? $statusCounts['dicuci'] ?? 0);
        $selesai  = (int) ($statusCounts['selesai'] ?? $statusCounts['siap'] ?? 0);
        $diambil  = (int) ($statusCounts['diambil'] ?? $statusCounts['selesai_diambil'] ?? 0);

        $totalPesanan = $rows->count();
        $pendapatan   = (float) Pembayaran::sum('total_harga');

        $pesananTerbaru = Pesanan::with(['user', 'pembayaran'])
            ->orderBy($pkPesanan, 'desc')
            ->limit(5)
            ->get();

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
            'totalPesanan',
            'statusCounts',
            'pendapatan',
            'pesananTerbaru',
            'chartTanggal',
            'chartPendapatan'
        ));
    }
}

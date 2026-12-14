<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\DetailPesanan;

class PesananPelangganController extends Controller
{
    public function create()
    {
        $layanan = Layanan::where('status_aktif', 1)->orderBy('id_layanan', 'asc')->get();
        return view('portal_pelanggan.pesan', compact('layanan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tgl_pesan' => 'nullable|date',
            'id_layanan' => 'required|array|min:1',
            'id_layanan.*' => 'required|exists:layanan,id_layanan',
            'catatan' => 'nullable|string|max:255',
        ]);

        $tglPesan = $request->filled('tgl_pesan') ? $request->tgl_pesan : now();
        $kode = Pesanan::generateKode((int) $request->id_layanan[0]);

        DB::transaction(function () use ($request, $tglPesan, $kode) {
            $pesanan = Pesanan::create([
                'kode_pesanan' => $kode,
                'id_user' => Auth::id(),
                'tgl_pesan' => $tglPesan,
                'status' => 'menunggu',
                'total_harga' => 0,
                'catatan' => $request->catatan,
            ]);

            foreach ($request->id_layanan as $idLayanan) {
                $layanan = Layanan::findOrFail($idLayanan);
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_layanan' => $layanan->id_layanan,
                    'jumlah' => 0,
                    'harga' => $layanan->harga,
                    'total_harga' => 0,
                ]);
            }
        });

        return redirect()->route('portal.status')
            ->with('success', "Pesanan {$kode} berhasil dikirim. Menunggu penjemputan dan penimbangan.");
    }

    public function status()
    {
        $pesanan = Pesanan::with(['details.layanan', 'pembayaran'])
            ->where('id_user', Auth::id())
            ->orderBy('id_pesanan', 'asc')
            ->get();

        return view('portal_pelanggan.status', compact('pesanan'));
    }
}

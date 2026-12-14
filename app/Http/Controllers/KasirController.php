<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;

class KasirController extends Controller
{
    public function index(Request $request)
    {
        $layananList = Layanan::where('status_aktif', 1)->get();
        $pelangganList = User::where('role', 'pelanggan')->orderBy('nama')->get();

        $pesananMasuk = Pesanan::with(['user', 'details.layanan', 'pembayaran'])
            ->whereIn('status', ['menunggu', 'diproses', 'selesai'])
            ->orderBy('id_pesanan', 'asc')
            ->get();

        $selectedPesanan = null;
        $modeLangsung = $request->boolean('langsung');

        if (!$modeLangsung) {
            if ($request->filled('id_pesanan')) {
                $selectedPesanan = Pesanan::with(['user', 'details.layanan', 'pembayaran'])
                    ->find($request->id_pesanan);
            } elseif ($request->filled('kode')) {
                $keyword = str_replace('-', '', trim($request->kode));
                $selectedPesanan = Pesanan::with(['user', 'details.layanan', 'pembayaran'])
                    ->where('kode_pesanan', 'like', "%{$keyword}%")
                    ->orWhereHas('user', fn($q) => $q->where('nama', 'like', "%{$request->kode}%"))
                    ->orderBy('id_pesanan', 'desc')
                    ->first();
            } else {
                $selectedPesanan = $pesananMasuk->first();
            }
        }

        return view('kasir.index', compact(
            'layananList',
            'pelangganList',
            'pesananMasuk',
            'selectedPesanan',
            'modeLangsung'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tgl_pesan' => 'nullable|date',
            'id_layanan' => 'required|array|min:1',
            'id_layanan.*' => 'required|exists:layanan,id_layanan',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|numeric|min:0.1',
            'action_type' => 'required|in:simpan,bayar',
        ]);

        $pesananId = null;
        $tglDipilih = $request->filled('tgl_pesan') ? $request->tgl_pesan : now();

        DB::transaction(function () use ($request, &$pesananId, $tglDipilih) {
            if ($request->filled('id_pesanan')) {
                $pesanan = Pesanan::findOrFail($request->id_pesanan);
                DetailPesanan::where('id_pesanan', $pesanan->id_pesanan)->delete();
            } else {
                $request->validate(['id_user' => 'required|exists:users,id_user']);
                $kode = Pesanan::generateKode((int) $request->id_layanan[0]);

                $pesanan = Pesanan::create([
                    'kode_pesanan' => $kode,
                    'id_user' => $request->id_user,
                    'tgl_pesan' => $tglDipilih,
                    'status' => 'diproses',
                    'total_harga' => 0,
                ]);
            }

            $grandTotal = 0;
            foreach ($request->id_layanan as $idx => $idLayanan) {
                $layanan = Layanan::findOrFail($idLayanan);
                $qty = (float) $request->jumlah[$idx];
                $subtotal = $qty * (float) $layanan->harga;
                $grandTotal += $subtotal;

                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_layanan' => $layanan->id_layanan,
                    'jumlah' => $qty,
                    'harga' => $layanan->harga,
                    'total_harga' => $subtotal,
                ]);
            }

            $pesanan->update([
                'tgl_pesan' => $tglDipilih,
                'total_harga' => $grandTotal,
                'status' => $pesanan->status === 'menunggu' ? 'diproses' : $pesanan->status,
            ]);

            if ($request->action_type === 'bayar') {
                $request->validate(['metode' => 'required|in:tunai,transfer,qris']);
                Pembayaran::updateOrCreate(
                    ['id_pesanan' => $pesanan->id_pesanan],
                    [
                        'id_user' => Auth::id(),
                        'tgl_bayar' => now(),
                        'metode' => $request->metode,
                        'total_harga' => $grandTotal,
                    ]
                );

                $pesanan->update([
                    'status' => 'diambil',
                    'tgl_diambil' => now(),
                ]);
            }

            $pesananId = $pesanan->id_pesanan;
        });

        if ($request->action_type === 'bayar') {
            return redirect()->route('kasir.nota', $pesananId);
        }

        $p = Pesanan::find($pesananId);
        return redirect()->route('kasir.index', ['id_pesanan' => $p->id_pesanan])
            ->with('success', 'Pesanan, tanggal, dan berat timbangan berhasil disimpan.');
    }

    public function nota($id)
    {
        $pesanan = Pesanan::with(['user', 'details.layanan', 'pembayaran'])->findOrFail($id);
        return view('kasir.nota', compact('pesanan'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $status = $request->status;

        $transaksi = Pesanan::with(['user', 'pembayaran'])
            ->when($search, fn($q) => $q->where('kode_pesanan', 'like', "%$search%")
                ->orWhereHas('user', fn($u) => $u->where('nama', 'like', "%$search%")))
            ->when($status, fn($q) => $q->where('status', $status))
            ->orderBy('id_pesanan', 'desc')
            ->get();

        return view('transaksi.index', compact('transaksi', 'search', 'status'));
    }

    public function show($id)
    {
        $pesanan = Pesanan::with(['user', 'details.layanan', 'pembayaran'])->findOrFail($id);
        return view('transaksi.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,diambil,dibatalkan',
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $data = ['status' => $request->status];

        if ($request->status === 'selesai') {
            $data['tgl_selesai'] = now();
        } elseif ($request->status === 'diambil') {
            $data['tgl_diambil'] = now();
        }

        $pesanan->update($data);
        return back()->with('success', 'Status laundry berhasil diperbarui.');
    }
}
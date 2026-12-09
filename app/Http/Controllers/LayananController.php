<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Layanan;

class LayananController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $layanan = Layanan::when($search, fn($q) => $q->where('nama_layanan', 'like', "%$search%"))
            ->orderBy('id_layanan', 'asc')
            ->get();

        return view('layanan.index', compact('layanan', 'search'));
    }

    public function create()
    {
        return view('layanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'satuan' => 'required|in:kg,pcs',
            'harga' => 'required|numeric|min:0',
            'estimasi_jam' => 'required|integer|min:1',
            'status_aktif' => 'required|boolean',
        ]);

        Layanan::create($request->only('nama_layanan', 'satuan', 'harga', 'estimasi_jam', 'status_aktif'));
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $layanan = Layanan::findOrFail($id);
        return view('layanan.show', compact('layanan'));
    }

    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);
        return view('layanan.edit', compact('layanan'));
    }

    public function update(Request $request, $id)
    {
        $layanan = Layanan::findOrFail($id);
        $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'satuan' => 'required|in:kg,pcs',
            'harga' => 'required|numeric|min:0',
            'estimasi_jam' => 'required|integer|min:1',
            'status_aktif' => 'required|boolean',
        ]);

        $layanan->update($request->only('nama_layanan', 'satuan', 'harga', 'estimasi_jam', 'status_aktif'));
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Layanan::findOrFail($id)->delete();
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
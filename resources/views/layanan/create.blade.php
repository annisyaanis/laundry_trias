@extends('layouts.admin')
@section('title', 'Tambah Layanan')
@section('admin_content')
<h1 class="text-lg font-bold text-neutral-800 mb-4">Tambah Layanan</h1>

<form action="{{ route('layanan.store') }}" method="POST" class="max-w-lg space-y-3.5 border border-neutral-300 p-5 rounded-lg bg-neutral-50">
    @csrf
    <div>
        <label class="block text-xs font-semibold mb-1">Nama Layanan</label>
        <input type="text" name="nama_layanan" required class="w-full px-3 py-2 bg-white border border-neutral-300 rounded text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Satuan</label>
        <select name="satuan" required class="w-full px-3 py-2 bg-white border border-neutral-300 rounded text-sm">
            <option value="kg">kg</option>
            <option value="pcs">pcs</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Harga (Rp)</label>
        <input type="number" name="harga" required class="w-full px-3 py-2 bg-white border border-neutral-300 rounded text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Estimasi Pengerjaan (Jam)</label>
        <input type="number" name="estimasi_jam" required class="w-full px-3 py-2 bg-white border border-neutral-300 rounded text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Status Aktif</label>
        <select name="status_aktif" class="w-full px-3 py-2 bg-white border border-neutral-300 rounded text-sm">
            <option value="1">Aktif</option>
            <option value="0">Nonaktif</option>
        </select>
    </div>
    <div class="flex gap-2 pt-2">
        <button type="submit" class="px-4 py-2 bg-neutral-700 text-white text-sm rounded">Simpan</button>
        <a href="{{ route('layanan.index') }}" class="px-4 py-2 bg-neutral-200 text-neutral-800 text-sm rounded">Batal</a>
    </div>
</form>
@endsection
@extends('layouts.admin')
@section('title', 'Edit Layanan')
@section('admin_content')
<h1 class="text-lg font-bold text-neutral-800 mb-4">Edit Layanan</h1>

<form action="{{ route('layanan.update', $layanan->id_layanan) }}" method="POST" class="max-w-lg space-y-3.5 border border-neutral-300 p-5 rounded-lg bg-neutral-50">
    @csrf @method('PUT')
    <div>
        <label class="block text-xs font-semibold mb-1">Nama Layanan</label>
        <input type="text" name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required class="w-full px-3 py-2 bg-white border border-neutral-300 rounded text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Satuan</label>
        <select name="satuan" required class="w-full px-3 py-2 bg-white border border-neutral-300 rounded text-sm">
            <option value="kg" {{ $layanan->satuan == 'kg' ? 'selected' : '' }}>kg</option>
            <option value="pcs" {{ $layanan->satuan == 'pcs' ? 'selected' : '' }}>pcs</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Harga (Rp)</label>
        <input type="number" name="harga" value="{{ old('harga', (int)$layanan->harga) }}" required class="w-full px-3 py-2 bg-white border border-neutral-300 rounded text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Estimasi Pengerjaan (Jam)</label>
        <input type="number" name="estimasi_jam" value="{{ old('estimasi_jam', $layanan->estimasi_jam) }}" required class="w-full px-3 py-2 bg-white border border-neutral-300 rounded text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Status Aktif</label>
        <select name="status_aktif" class="w-full px-3 py-2 bg-white border border-neutral-300 rounded text-sm">
            <option value="1" {{ $layanan->status_aktif == 1 ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ $layanan->status_aktif == 0 ? 'selected' : '' }}>Nonaktif</option>
        </select>
    </div>
    <div class="flex gap-2 pt-2">
        <button type="submit" class="px-4 py-2 bg-neutral-700 text-white text-sm rounded">Update</button>
        <a href="{{ route('layanan.index') }}" class="px-4 py-2 bg-neutral-200 text-neutral-800 text-sm rounded">Batal</a>
    </div>
</form>
@endsection
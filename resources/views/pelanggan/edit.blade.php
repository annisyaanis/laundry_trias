@extends('layouts.admin')
@section('title', 'Edit Pelanggan')
@section('admin_content')
<h1 class="text-lg font-bold text-neutral-800 mb-4">Edit Pelanggan</h1>

@if($errors->any())
    <div class="mb-4 p-3 bg-neutral-100 border border-neutral-400 text-sm rounded">{{ $errors->first() }}</div>
@endif

<form action="{{ route('pelanggan.update', $pelanggan->id_user) }}" method="POST" class="max-w-lg space-y-3.5 border border-neutral-300 p-5 rounded-lg bg-neutral-50">
    @csrf @method('PUT')
    <div>
        <label class="block text-xs font-semibold mb-1">Nama Lengkap</label>
        <input type="text" name="nama" value="{{ old('nama', $pelanggan->nama) }}" required class="w-full px-3 py-2 bg-white border border-neutral-300 rounded text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Username</label>
        <input type="text" name="username" value="{{ old('username', $pelanggan->username) }}" required class="w-full px-3 py-2 bg-white border border-neutral-300 rounded text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Password Baru (Opsional)</label>
        <input type="password" name="password" placeholder="Kosongkan jika tidak diganti" class="w-full px-3 py-2 bg-white border border-neutral-300 rounded text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">No. HP</label>
        <input type="text" name="no_hp" value="{{ old('no_hp', $pelanggan->no_hp) }}" required class="w-full px-3 py-2 bg-white border border-neutral-300 rounded text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Alamat</label>
        <textarea name="alamat" rows="3" required class="w-full px-3 py-2 bg-white border border-neutral-300 rounded text-sm">{{ old('alamat', $pelanggan->alamat) }}</textarea>
    </div>
    <div class="flex gap-2 pt-2">
        <button type="submit" class="px-4 py-2 bg-neutral-700 text-white text-sm rounded">Update</button>
        <a href="{{ route('pelanggan.index') }}" class="px-4 py-2 bg-neutral-200 text-neutral-800 text-sm rounded">Batal</a>
    </div>
</form>
@endsection

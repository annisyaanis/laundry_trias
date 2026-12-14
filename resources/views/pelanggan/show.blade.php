@extends('layouts.admin')
@section('title', 'Detail Pelanggan')
@section('admin_content')
<h1 class="text-lg font-bold text-neutral-800 mb-4">Detail Pelanggan</h1>

<div class="max-w-lg border border-neutral-300 rounded-lg p-5 bg-neutral-50 space-y-2 text-sm mb-5">
    <div><span class="font-semibold">Nama:</span> {{ $pelanggan->nama }}</div>
    <div><span class="font-semibold">Username:</span> {{ $pelanggan->username }}</div>
    <div><span class="font-semibold">No. HP:</span> {{ $pelanggan->no_hp }}</div>
    <div><span class="font-semibold">Alamat:</span> {{ $pelanggan->alamat }}</div>
    <div><span class="font-semibold">Total Pesanan:</span> {{ $pelanggan->pesanan->count() }} transaksi</div>
</div>

<a href="{{ route('pelanggan.index') }}" class="px-4 py-2 bg-neutral-200 text-neutral-800 text-sm rounded">Kembali</a>
@endsection

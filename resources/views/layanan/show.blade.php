@extends('layouts.admin')
@section('title', 'Detail Layanan')
@section('admin_content')
<h1 class="text-lg font-bold text-neutral-800 mb-4">Detail Layanan</h1>

<div class="max-w-lg border border-neutral-300 rounded-lg p-5 bg-neutral-50 space-y-2 text-sm mb-5">
    <div><span class="font-semibold">Nama Layanan:</span> {{ $layanan->nama_layanan }}</div>
    <div><span class="font-semibold">Satuan:</span> {{ $layanan->satuan }}</div>
    <div><span class="font-semibold">Harga:</span> Rp {{ number_format($layanan->harga, 0, ',', '.') }}</div>
    <div><span class="font-semibold">Estimasi:</span> {{ $layanan->estimasi_jam }} Jam</div>
    <div><span class="font-semibold">Status:</span> {{ $layanan->status_aktif ? 'Aktif' : 'Nonaktif' }}</div>
</div>

<a href="{{ route('layanan.index') }}" class="px-4 py-2 bg-neutral-200 text-neutral-800 text-sm rounded">Kembali</a>
@endsection
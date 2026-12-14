@extends('layouts.admin')
@section('title', 'Detail Transaksi ' . $pesanan->kode_pesanan)
@section('admin_content')
<h1 class="text-lg font-bold text-neutral-800 mb-4">Detail Transaksi {{ $pesanan->kode_pesanan }}</h1>

<div class="max-w-xl border border-neutral-300 rounded-lg p-5 bg-neutral-50 space-y-2 text-sm mb-4">
    <div><span class="font-semibold">Pelanggan:</span> {{ $pesanan->user->nama }} ({{ $pesanan->user->no_hp }})</div>
    <div><span class="font-semibold">Tanggal Pesan:</span> {{ $pesanan->tgl_pesan }}</div>
    <div><span class="font-semibold">Status:</span> <span class="capitalize">{{ $pesanan->status }}</span></div>
    <div><span class="font-semibold">Catatan:</span> {{ $pesanan->catatan ?? '-' }}</div>
    <div><span class="font-semibold">Total Harga:</span> Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</div>
</div>

<div class="max-w-xl border border-neutral-300 rounded-lg overflow-hidden mb-5">
    <table class="w-full text-left text-sm">
        <thead class="bg-neutral-200 border-b border-neutral-300">
            <tr>
                <th class="p-2.5">Layanan</th>
                <th class="p-2.5">Jumlah</th>
                <th class="p-2.5">Subtotal</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @foreach($pesanan->details as $d)
            <tr>
                <td class="p-2.5">{{ $d->layanan->nama_layanan }}</td>
                <td class="p-2.5">{{ $d->jumlah }} {{ $d->layanan->satuan }}</td>
                <td class="p-2.5">Rp {{ number_format($d->total_harga, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<a href="{{ route('transaksi.index') }}" class="px-4 py-2 bg-neutral-200 text-neutral-800 text-sm rounded">Kembali</a>
@endsection

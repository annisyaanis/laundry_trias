@extends('layouts.admin')
@section('title', 'Laporan Pendapatan')
@section('admin_content')
@php
    $listLaporan = $laporan->sortBy('id_pembayaran')->values();
@endphp

<h1 class="text-lg font-bold text-neutral-800 mb-4">Laporan</h1>

<form method="GET" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 mb-5 no-print">
    <input type="date" name="dari" value="{{ $dari }}" class="w-full sm:w-auto px-3 py-2 border border-neutral-300 rounded-md text-sm">
    <input type="date" name="sampai" value="{{ $sampai }}" class="w-full sm:w-auto px-3 py-2 border border-neutral-300 rounded-md text-sm">
    <div class="flex gap-2 w-full sm:w-auto">
        <button type="submit" class="flex-1 sm:flex-initial px-4 py-2 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-900 text-xs sm:text-sm font-semibold rounded-md transition">
            Tampilkan
        </button>
        <button type="button" onclick="window.print()" class="flex-1 sm:flex-initial px-4 py-2 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-900 text-xs sm:text-sm font-semibold rounded-md transition">
            Cetak
        </button>
    </div>
</form>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mb-5">
    <div class="border border-neutral-300 rounded-lg p-4 bg-neutral-50">
        <p class="text-xs text-neutral-500">Jumlah Pesanan</p>
        <p class="text-xl font-bold text-neutral-800 mt-1">{{ $jumlahPesanan }}</p>
    </div>
    <div class="border border-neutral-300 rounded-lg p-4 bg-neutral-50">
        <p class="text-xs text-neutral-500">Pendapatan</p>
        <p class="text-xl font-bold text-neutral-800 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
    </div>
</div>

<!-- Tampilan Card di Mobile (Anti Terpotong) -->
<div class="md:hidden space-y-3">
    @forelse($listLaporan as $index => $row)
    <div class="border border-neutral-300 rounded-xl p-3.5 bg-neutral-50 space-y-1.5">
        <div class="flex items-start justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-neutral-200 border border-neutral-300 text-xs font-bold flex items-center justify-center shrink-0">
                    {{ $index + 1 }}
                </span>
                <div>
                    <div class="font-bold text-sm text-neutral-900">{{ $row->pesanan->kode_pesanan }}</div>
                    <div class="text-xs text-neutral-600">{{ $row->pesanan->user->nama }}</div>
                </div>
            </div>
            <div class="text-right shrink-0">
                <div class="font-bold text-sm text-neutral-900">Rp {{ number_format($row->total_harga, 0, ',', '.') }}</div>
                <div class="text-[11px] uppercase font-semibold text-neutral-500">{{ $row->metode }}</div>
            </div>
        </div>
        <div class="text-[11px] text-neutral-500 pt-1 border-t border-neutral-200">
            Tanggal Bayar: {{ \Carbon\Carbon::parse($row->tgl_bayar)->format('d/m/Y H:i') }}
        </div>
    </div>
    @empty
    <p class="text-sm text-neutral-500 text-center py-6">Tidak ada data pada rentang tanggal ini.</p>
    @endforelse
</div>

<!-- Tampilan Tabel di Desktop -->
<div class="hidden md:block border border-neutral-300 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead class="bg-neutral-200 border-b border-neutral-300">
            <tr>
                <th class="p-3 w-14 text-center">No</th>
                <th class="p-3">Tanggal</th>
                <th class="p-3">Kode</th>
                <th class="p-3">Pelanggan</th>
                <th class="p-3">Metode</th>
                <th class="p-3">Total Harga</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($listLaporan as $index => $row)
            <tr class="{{ $loop->last ? 'bg-neutral-50' : '' }}">
                <td class="p-3 text-center font-semibold text-neutral-700">{{ $index + 1 }}</td>
                <td class="p-3 whitespace-nowrap">{{ \Carbon\Carbon::parse($row->tgl_bayar)->format('d/m/Y H:i') }}</td>
                <td class="p-3 font-medium whitespace-nowrap">{{ $row->pesanan->kode_pesanan }}</td>
                <td class="p-3">{{ $row->pesanan->user->nama }}</td>
                <td class="p-3 uppercase whitespace-nowrap">{{ $row->metode }}</td>
                <td class="p-3 whitespace-nowrap">Rp {{ number_format($row->total_harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-4 text-center text-neutral-500">Tidak ada data pada rentang tanggal ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
@extends('layouts.admin')
@section('title', 'Layanan dan Harga')
@section('admin_content')
@php
    $listLayanan = $layanan->sortBy('id_layanan')->values();
@endphp

<h1 class="text-lg font-bold text-neutral-800 mb-4">Layanan dan Harga</h1>

<form method="GET" class="mb-3">
    <input type="text" name="search" value="{{ $search }}" placeholder="Cari layanan..."
        class="w-full px-3.5 py-2 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
</form>

<a href="{{ route('layanan.create') }}"
   class="block w-full text-center py-2.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-900 text-sm font-semibold rounded-md mb-4 transition">
    + Tambah Layanan
</a>

<!-- Tampilan Card di Mobile (Anti Terpotong) -->
<div class="md:hidden space-y-3">
    @forelse($listLayanan as $index => $l)
    <div class="border border-neutral-300 rounded-xl p-3.5 bg-neutral-50 space-y-2.5">
        <div class="flex items-start justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-neutral-200 border border-neutral-300 text-xs font-bold flex items-center justify-center shrink-0">
                    {{ $index + 1 }}
                </span>
                <div>
                    <div class="font-bold text-sm text-neutral-900">{{ $l->nama_layanan }}</div>
                    <div class="text-xs text-neutral-500">Estimasi: {{ $l->estimasi_jam }} Jam • Satuan: {{ $l->satuan }}</div>
                </div>
            </div>
            <div class="text-right shrink-0">
                <div class="font-bold text-sm text-neutral-900">Rp {{ number_format($l->harga, 0, ',', '.') }}</div>
                <div class="text-[11px] text-neutral-500">/ {{ $l->satuan }}</div>
            </div>
        </div>

        <div class="pt-2 border-t border-neutral-200 flex items-center justify-end gap-1.5">
            <a href="{{ route('layanan.show', $l->id_layanan) }}"
               class="px-2.5 py-1 bg-white hover:bg-neutral-100 border border-neutral-300 text-neutral-800 text-xs font-medium rounded">
                Detail
            </a>
            <a href="{{ route('layanan.edit', $l->id_layanan) }}"
               class="px-2.5 py-1 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-medium rounded">
                Edit
            </a>
            <form action="{{ route('layanan.destroy', $l->id_layanan) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus layanan {{ $l->nama_layanan }}?')">
                @csrf @method('DELETE')
                <button type="submit"
                    class="px-2.5 py-1 bg-neutral-200 hover:bg-neutral-300 border border-neutral-400 text-neutral-900 text-xs font-semibold rounded">
                    Hapus
                </button>
            </form>
        </div>
    </div>
    @empty
    <p class="text-sm text-neutral-500 text-center py-6">Belum ada data layanan.</p>
    @endforelse
</div>

<!-- Tampilan Tabel di Desktop -->
<div class="hidden md:block border border-neutral-300 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead class="bg-neutral-200 border-b border-neutral-300">
            <tr>
                <th class="p-3 w-14 text-center">No</th>
                <th class="p-3">Layanan</th>
                <th class="p-3">Satuan</th>
                <th class="p-3">Harga</th>
                <th class="p-3">Estimasi</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($listLayanan as $index => $l)
            <tr class="{{ $loop->last ? 'bg-neutral-50' : '' }}">
                <td class="p-3 text-center font-semibold text-neutral-700">{{ $index + 1 }}</td>
                <td class="p-3 font-medium">{{ $l->nama_layanan }}</td>
                <td class="p-3">{{ $l->satuan }}</td>
                <td class="p-3 whitespace-nowrap">Rp {{ number_format($l->harga, 0, ',', '.') }}</td>
                <td class="p-3 whitespace-nowrap">{{ $l->estimasi_jam }} Jam</td>
                <td class="p-3 whitespace-nowrap">
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('layanan.show', $l->id_layanan) }}" class="px-2.5 py-1 bg-neutral-100 border border-neutral-300 text-neutral-800 text-xs rounded">Detail</a>
                        <a href="{{ route('layanan.edit', $l->id_layanan) }}" class="px-2.5 py-1 bg-neutral-200 border border-neutral-300 text-neutral-800 text-xs rounded">Edit</a>
                        <form action="{{ route('layanan.destroy', $l->id_layanan) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus layanan {{ $l->nama_layanan }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-2.5 py-1 bg-neutral-200 hover:bg-neutral-300 border border-neutral-400 text-neutral-900 text-xs font-semibold rounded">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-4 text-center text-neutral-500">Belum ada data layanan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
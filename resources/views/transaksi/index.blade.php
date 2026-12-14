@extends('layouts.admin')
@section('title', 'Data Transaksi')
@section('admin_content')
@php
    $listTransaksi = $transaksi->sortBy('id_pesanan')->values();
@endphp

<h1 class="text-lg font-bold text-neutral-800 mb-4">Data Transaksi</h1>

<form method="GET" class="flex flex-col sm:flex-row gap-2 mb-4">
    <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode / pelanggan..."
        class="w-full px-3.5 py-2 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
    <select name="status" onchange="this.form.submit()" class="w-full sm:w-44 px-3 py-2 border border-neutral-300 rounded-md text-sm">
        <option value="">Semua Status</option>
        @foreach(['menunggu', 'diproses', 'selesai', 'diambil', 'dibatalkan'] as $st)
            <option value="{{ $st }}" {{ $status == $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
        @endforeach
    </select>
</form>

<!-- Tampilan Card di Mobile (Anti Terpotong) -->
<div class="md:hidden space-y-3">
    @forelse($listTransaksi as $index => $t)
    <div class="border border-neutral-300 rounded-xl p-3.5 bg-neutral-50 space-y-2.5">
        <div class="flex items-start justify-between gap-2">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-neutral-200 border border-neutral-300 text-xs font-bold flex items-center justify-center shrink-0">
                        {{ $index + 1 }}
                    </span>
                    <a href="{{ route('transaksi.show', $t->id_pesanan) }}" class="font-bold text-sm text-neutral-900 underline">
                        {{ $t->kode_pesanan }}
                    </a>
                    @if($t->pembayaran)
                        <a href="{{ route('kasir.nota', $t->id_pesanan) }}" class="text-xs text-neutral-600 underline">[Nota]</a>
                    @endif
                </div>
                <div class="text-xs text-neutral-500 mt-1">
                    {{ \Carbon\Carbon::parse($t->tgl_pesan)->format('d/m/Y') }} • {{ $t->user->nama }}
                </div>
            </div>
            <div class="font-bold text-sm text-neutral-900 text-right shrink-0">
                Rp {{ number_format($t->total_harga, 0, ',', '.') }}
            </div>
        </div>

        <div class="pt-2 border-t border-neutral-200 flex items-center justify-between gap-2">
            <span class="text-xs text-neutral-600 font-medium">Status:</span>
            <form action="{{ route('transaksi.status', $t->id_pesanan) }}" method="POST" class="status-form">
                @csrf @method('PATCH')
                <select name="status"
                    data-current="{{ $t->status }}"
                    data-kode="{{ $t->kode_pesanan }}"
                    onchange="konfirmasiUbahStatus(this)"
                    class="px-2.5 py-1.5 border border-neutral-300 rounded text-xs bg-white font-semibold">
                    @foreach(['menunggu', 'diproses', 'selesai', 'diambil', 'dibatalkan'] as $st)
                        <option value="{{ $st }}" {{ $t->status == $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>
    @empty
    <p class="text-sm text-neutral-500 text-center py-6">Belum ada data transaksi.</p>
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
                <th class="p-3">Total Harga</th>
                <th class="p-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($listTransaksi as $index => $t)
            <tr class="{{ $loop->last ? 'bg-neutral-50' : '' }}">
                <td class="p-3 text-center font-semibold text-neutral-700">{{ $index + 1 }}</td>
                <td class="p-3 text-neutral-600 whitespace-nowrap">{{ \Carbon\Carbon::parse($t->tgl_pesan)->format('d/m/Y') }}</td>
                <td class="p-3 font-medium whitespace-nowrap">
                    <a href="{{ route('transaksi.show', $t->id_pesanan) }}" class="underline">{{ $t->kode_pesanan }}</a>
                    @if($t->pembayaran)
                        <a href="{{ route('kasir.nota', $t->id_pesanan) }}" class="ml-1 text-xs text-neutral-500">[Nota]</a>
                    @endif
                </td>
                <td class="p-3">{{ $t->user->nama }}</td>
                <td class="p-3 whitespace-nowrap">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                <td class="p-3 whitespace-nowrap">
                    <form action="{{ route('transaksi.status', $t->id_pesanan) }}" method="POST" class="status-form">
                        @csrf @method('PATCH')
                        <select name="status"
                            data-current="{{ $t->status }}"
                            data-kode="{{ $t->kode_pesanan }}"
                            onchange="konfirmasiUbahStatus(this)"
                            class="px-2 py-1 border border-neutral-300 rounded text-xs bg-neutral-50">
                            @foreach(['menunggu', 'diproses', 'selesai', 'diambil', 'dibatalkan'] as $st)
                                <option value="{{ $st }}" {{ $t->status == $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-4 text-center text-neutral-500">Belum ada data transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
function konfirmasiUbahStatus(selectEl) {
    const statusBaru = selectEl.value;
    const statusLama = selectEl.dataset.current;
    const kode = selectEl.dataset.kode;

    if (statusBaru === statusLama) return;

    const yakin = confirm(
        `Yakin ingin mengubah status pesanan ${kode} dari "${statusLama.toUpperCase()}" menjadi "${statusBaru.toUpperCase()}"?`
    );

    if (yakin) {
        selectEl.closest('form').submit();
    } else {
        selectEl.value = statusLama;
    }
}
</script>
@endsection

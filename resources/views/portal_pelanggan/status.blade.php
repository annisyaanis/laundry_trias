@extends('layouts.app')
@section('title', 'Status Pesanan - Trias Laundry')
@section('content')

@php
    $daftarPesanan = $pesanan->sortBy('id_pesanan')->values();
@endphp

<!-- Navbar Portal Pelanggan -->
<header class="bg-white border-b border-neutral-300 sticky top-0 z-30">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="{{ route('portal.beranda') }}" class="font-bold text-lg tracking-wider text-neutral-900">
            TRIAS LAUNDRY
        </a>

        <div class="flex items-center gap-4 md:gap-6 text-sm">
            <nav class="flex items-center gap-4 md:gap-6 text-neutral-600">
                <a href="{{ route('portal.beranda') }}" class="hover:text-neutral-900">Beranda</a>
                <a href="{{ route('portal.pesan') }}" class="hover:text-neutral-900">Pesan</a>
                <a href="{{ route('portal.status') }}" class="font-semibold text-neutral-900 underline">Status</a>
                <a href="{{ route('portal.akun') }}" class="hover:text-neutral-900">Akun</a>
            </nav>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit"
                    class="px-3 py-1.5 bg-neutral-200 hover:bg-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>

<main class="max-w-5xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between gap-3 mb-5">
        <h1 class="text-xl font-bold text-neutral-900">Status Pesanan</h1>
        <a href="{{ route('portal.beranda') }}"
            class="px-3.5 py-1.5 bg-neutral-200 hover:bg-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
            &larr; Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3.5 bg-white border border-neutral-300 text-neutral-800 text-sm rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tampilan Tabel Desktop -->
    <div class="hidden md:block bg-white border border-neutral-300 rounded-xl overflow-hidden">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-neutral-200 text-neutral-800 border-b border-neutral-300">
                <tr>
                    <th class="p-3.5 w-14 text-center">No</th>
                    <th class="p-3.5">Kode</th>
                    <th class="p-3.5">Tanggal</th>
                    <th class="p-3.5">Layanan</th>
                    <th class="p-3.5">Status</th>
                    <th class="p-3.5">Pembayaran & Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200">
                @forelse($daftarPesanan as $index => $p)
                <tr class="{{ $loop->last ? 'bg-neutral-50' : '' }}">
                    <td class="p-3.5 text-center font-semibold text-neutral-700">{{ $index + 1 }}</td>
                    <td class="p-3.5 font-bold text-neutral-900">{{ $p->kode_pesanan }}</td>
                    <td class="p-3.5 text-neutral-600">{{ \Carbon\Carbon::parse($p->tgl_pesan)->format('d/m/Y H:i') }}</td>
                    <td class="p-3.5 text-neutral-700">
                        @foreach($p->details as $d)
                            <div>
                                {{ $d->layanan->nama_layanan }}
                                {{ $d->jumlah > 0 ? "({$d->jumlah} {$d->layanan->satuan})" : '' }}
                            </div>
                        @endforeach
                    </td>
                    <td class="p-3.5">
                        <span class="px-2.5 py-1 text-xs rounded bg-neutral-200 text-neutral-900 font-semibold capitalize">
                            {{ $p->status }}
                        </span>
                    </td>
                    <td class="p-3.5">
                        @if($p->total_harga > 0)
                            <div class="font-semibold text-neutral-900">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</div>
                            <div class="text-xs text-neutral-600 mt-0.5">
                                {{ $p->pembayaran ? 'Lunas (' . strtoupper($p->pembayaran->metode) . ')' : 'Belum dibayar' }}
                            </div>
                        @else
                            <span class="text-xs text-neutral-500 italic">Menunggu ditimbang</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-5 text-center text-neutral-500">Belum ada pesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Tampilan Card Mobile -->
    <div class="md:hidden space-y-3">
        @forelse($daftarPesanan as $index => $p)
        <div class="bg-white border border-neutral-300 rounded-xl p-4">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-neutral-800 text-white text-xs font-bold flex items-center justify-center">
                        {{ $index + 1 }}
                    </span>
                    <span class="font-bold text-sm text-neutral-900">{{ $p->kode_pesanan }}</span>
                </div>
                <span class="text-xs px-2.5 py-0.5 bg-neutral-200 text-neutral-800 font-semibold rounded capitalize">
                    {{ $p->status }}
                </span>
            </div>

            <p class="text-xs text-neutral-500 mt-2">
                {{ \Carbon\Carbon::parse($p->tgl_pesan)->format('d/m/Y H:i') }}
            </p>

            <div class="text-xs text-neutral-700 mt-2 space-y-0.5">
                @foreach($p->details as $d)
                    <div>
                        • {{ $d->layanan->nama_layanan }}
                        {{ $d->jumlah > 0 ? "({$d->jumlah} {$d->layanan->satuan})" : '' }}
                    </div>
                @endforeach
            </div>

            <div class="mt-2.5 pt-2 border-t border-neutral-200 text-xs font-medium text-neutral-800">
                @if($p->total_harga > 0)
                    Total: Rp {{ number_format($p->total_harga, 0, ',', '.') }}
                    ({{ $p->pembayaran ? 'Lunas - ' . strtoupper($p->pembayaran->metode) : 'Belum dibayar' }})
                @else
                    Menunggu ditimbang
                @endif
            </div>
        </div>
        @empty
        <p class="text-sm text-neutral-500 text-center py-6">Belum ada pesanan.</p>
        @endforelse
    </div>

    <p class="text-xs text-neutral-500 mt-4">
        Alur Status: Menunggu &rarr; Diproses &rarr; Selesai &rarr; Diambil
    </p>
</main>

@endsection

@extends('layouts.app')
@section('title', 'Nota ' . $pesanan->kode_pesanan)
@section('content')
<div class="max-w-sm mx-auto my-8 bg-white border border-neutral-300 p-6 text-sm font-mono text-left">
    <!-- Header & Alamat Lengkap -->
    <div class="text-center border-b border-dashed border-neutral-400 pb-3 mb-3">
        <h2 class="font-bold text-base tracking-wide text-neutral-900">TRIAS LAUNDRY</h2>
        <p class="text-[11px] text-neutral-600 leading-snug mt-1">
            Jl. Sudirman No. 12, Kel. Pasar II,<br>
            Kec. Prabumulih Timur, Kota Prabumulih,<br>
            Sumatera Selatan 31111
        </p>
        <p class="text-[11px] text-neutral-600 mt-1">Telp/WA: 0812-3456-7890</p>
        <p class="text-[11px] font-semibold text-neutral-700 mt-1">Nota Pembayaran Laundry</p>
    </div>

    <!-- Info Pesanan & Data Pelanggan (Rata Kiri & Titik Dua Sejajar) -->
    <div class="space-y-1 text-xs mb-3">
        <div class="grid grid-cols-[76px_10px_1fr] items-start text-left">
            <span>Kode</span>
            <span>:</span>
            <span class="font-semibold">{{ $pesanan->kode_pesanan }}</span>
        </div>
        <div class="grid grid-cols-[76px_10px_1fr] items-start text-left">
            <span>Pelanggan</span>
            <span>:</span>
            <span>{{ $pesanan->user->nama }}</span>
        </div>
        <div class="grid grid-cols-[76px_10px_1fr] items-start text-left">
            <span>No. HP</span>
            <span>:</span>
            <span>{{ $pesanan->user->no_hp }}</span>
        </div>
        <div class="grid grid-cols-[76px_10px_1fr] items-start text-left">
            <span>Tanggal</span>
            <span>:</span>
            <span>{{ \Carbon\Carbon::parse($pesanan->tgl_pesan)->format('d/m/Y H:i') }}</span>
        </div>
        <div class="grid grid-cols-[76px_10px_1fr] items-start text-left">
            <span>Metode</span>
            <span>:</span>
            <span class="uppercase">{{ $pesanan->pembayaran->metode ?? '-' }}</span>
        </div>
        @if($pesanan->user->alamat)
            <div class="grid grid-cols-[76px_10px_1fr] items-start text-left pt-0.5">
                <span>Alamat</span>
                <span>:</span>
                <span class="text-[11px] text-neutral-700 leading-snug">{{ $pesanan->user->alamat }}</span>
            </div>
        @endif
    </div>

    <!-- Rincian Layanan -->
    <div class="border-t border-b border-dashed border-neutral-400 py-2 my-2 space-y-1.5 text-xs">
        @foreach($pesanan->details as $d)
        <div>
            <div class="font-semibold text-left">{{ $d->layanan->nama_layanan }}</div>
            <div class="flex justify-between text-neutral-600">
                <span>{{ $d->jumlah }} {{ $d->layanan->satuan }} x Rp {{ number_format($d->harga, 0, ',', '.') }}</span>
                <span>Rp {{ number_format($d->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Total Bayar -->
    <div class="flex justify-between font-bold text-sm pt-1">
        <span>TOTAL BAYAR</span>
        <span>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
    </div>

    <!-- Cap / Stempel Resmi -->
    <div class="mt-5 pt-3 border-t border-dashed border-neutral-300 flex items-end justify-between text-[11px]">
        <div class="text-neutral-500 leading-tight text-left">
            <p>Terima kasih telah</p>
            <p>mempercayakan cucian Anda.</p>
        </div>

        <div class="relative w-28 h-20 flex items-center justify-center select-none">
            <div class="w-24 h-16 border-2 border-neutral-700 rounded-lg -rotate-12 flex flex-col items-center justify-center text-center px-1.5 py-1 text-neutral-800">
                <span class="text-[8px] font-bold tracking-widest uppercase border-b border-neutral-500 pb-0.5 w-full">
                    CAP RESMI
                </span>
                <span class="text-[10px] font-extrabold tracking-tight leading-tight mt-0.5">
                    TRIAS LAUNDRY
                </span>
                <span class="text-[8px] font-semibold uppercase tracking-wider text-neutral-700">
                    {{ $pesanan->pembayaran ? 'LUNAS' : 'TERCATAT' }}
                </span>
            </div>
        </div>
    </div>

    <div class="mt-6 flex gap-2 no-print">
        <button onclick="window.print()" class="w-full py-2 bg-neutral-700 text-white text-xs rounded">Cetak Nota</button>
        <a href="{{ route('kasir.index') }}" class="w-full py-2 bg-neutral-200 text-center text-xs rounded">Kembali</a>
    </div>
</div>
@endsection
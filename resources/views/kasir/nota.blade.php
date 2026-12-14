@extends('layouts.app')
@section('title', 'Nota ' . $pesanan->kode_pesanan)
@section('content')
<style>
    .stempel-bulat-nota {
        width: 106px;
        height: 106px;
        border-radius: 9999px;
        border: 2.5px solid #1e3a8a;
        color: #1e3a8a;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 10px;
        transform: rotate(-10deg);
        user-select: none;
        background: transparent;
        box-sizing: border-box;
    }

    .stempel-bulat-nota .cap-brand {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 9.5px;
        font-weight: 800;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        line-height: 1.2;
        border-bottom: 1.5px solid #1e3a8a;
        padding-bottom: 4px;
        margin-bottom: 4px;
        width: 100%;
    }

    .stempel-bulat-nota .cap-status {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11px;
        font-weight: 900;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        line-height: 1.1;
    }

    @media print {
        body {
            background: #ffffff !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .stempel-bulat-nota,
        .stempel-bulat-nota * {
            color: #1e3a8a !important;
            border-color: #1e3a8a !important;
            -webkit-text-fill-color: #1e3a8a !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

<div class="max-w-sm mx-auto my-8 bg-white border border-neutral-300 p-6 text-sm font-mono text-left text-neutral-900">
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

    <!-- Cap Bulat Biru TRIAS LAUNDRY - LUNAS -->
    <div class="mt-5 pt-3 border-t border-dashed border-neutral-300 flex items-center justify-between gap-2 text-[11px]">
        <div class="text-neutral-600 leading-tight text-left">
            <p>Terima kasih telah</p>
            <p>mempercayakan cucian Anda.</p>
        </div>

        <div class="stempel-bulat-nota shrink-0">
            <span class="cap-brand">TRIAS LAUNDRY</span>
            <span class="cap-status">{{ $pesanan->pembayaran ? 'LUNAS' : 'TERCATAT' }}</span>
        </div>
    </div>

    <div class="mt-6 flex gap-2 no-print">
        <button onclick="window.print()" class="w-full py-2 bg-neutral-700 text-white text-xs rounded cursor-pointer">Cetak Nota</button>
        <a href="{{ route('kasir.index') }}" class="w-full py-2 bg-neutral-200 text-neutral-900 text-center text-xs rounded">Kembali</a>
    </div>
</div>
@endsection

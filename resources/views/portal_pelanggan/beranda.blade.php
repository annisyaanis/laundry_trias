@extends('layouts.app')
@section('title', 'Beranda Pelanggan - Trias Laundry')
@section('content')

<!-- Navbar Portal Pelanggan -->
<header class="bg-white border-b border-neutral-300 sticky top-0 z-30">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="{{ route('portal.beranda') }}" class="font-bold text-lg tracking-wider text-neutral-900">
            TRIAS LAUNDRY
        </a>

        <div class="flex items-center gap-4 md:gap-6 text-sm">
            <nav class="flex items-center gap-4 md:gap-6 text-neutral-600">
                <a href="{{ route('portal.beranda') }}" class="font-semibold text-neutral-900 underline">Beranda</a>
                <a href="{{ route('portal.pesan') }}" class="hover:text-neutral-900">Pesan</a>
                <a href="{{ route('portal.status') }}" class="hover:text-neutral-900">Status</a>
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

<main class="max-w-6xl mx-auto px-4 py-8 space-y-8">
    @if(session('success'))
        <div class="p-3.5 bg-white border border-neutral-300 text-neutral-800 text-sm rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Banner Sambutan -->
    <section class="bg-neutral-200 border border-neutral-300 rounded-xl p-6 md:p-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-neutral-900">
                Selamat Datang, {{ Auth::user()->nama }}
            </h1>
            <p class="text-xs md:text-sm text-neutral-600 mt-1">
                Pilih layanan laundry sesuai kebutuhanmu, minta penjemputan, lalu pantau status dan pembayaranmu di sini.
            </p>
        </div>
        <a href="{{ route('portal.pesan') }}"
            class="px-5 py-2.5 bg-neutral-800 hover:bg-neutral-900 text-white text-sm font-medium rounded-md text-center shrink-0">
            Minta Jemput Pesanan
        </a>
    </section>

    <!-- Daftar Layanan & Harga -->
    <section>
        <div class="mb-5">
            <h2 class="text-lg md:text-xl font-bold text-neutral-900">Layanan dan Harga</h2>
            <p class="text-xs md:text-sm text-neutral-600 mt-0.5">
                Tarif per kilo atau satuan dihitung setelah cucian ditimbang di kasir.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($layanan as $item)
            @php
                $namaLower = strtolower($item->nama_layanan);
                if (str_contains($namaLower, 'setrika') && !str_contains($namaLower, 'cuci')) {
                    $imgFile = 'setrika.jpg';
                } elseif (str_contains($namaLower, 'bed') || str_contains($namaLower, 'lainnya') || $item->satuan === 'pcs') {
                    $imgFile = 'bed-cover.jpg';
                } elseif (str_contains($namaLower, 'kering')) {
                    $imgFile = 'cuci-kering.jpg';
                } else {
                    $imgFile = 'cuci-setrika.jpg';
                }
            @endphp
            <div class="bg-white border border-neutral-300 rounded-xl overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="w-full h-36 bg-neutral-100 border-b border-neutral-200 overflow-hidden">
                        <img src="{{ asset('images/layanan/' . $imgFile) }}" alt="{{ $item->nama_layanan }}"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-5 text-center">
                        <h3 class="font-bold text-base text-neutral-900">{{ $item->nama_layanan }}</h3>
                        <p class="text-sm font-bold text-neutral-800 mt-1.5">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                            <span class="text-xs font-normal text-neutral-500">/ {{ $item->satuan }}</span>
                        </p>
                        <p class="text-xs text-neutral-500 mt-1">Estimasi {{ $item->estimasi_jam }} jam</p>
                    </div>
                </div>

                <div class="px-5 pb-5">
                    <a href="{{ route('portal.pesan', ['layanan' => $item->id_layanan]) }}"
                        class="block w-full text-center py-2 bg-neutral-800 hover:bg-neutral-900 text-white text-xs font-semibold rounded-md transition">
                        Pesan Sekarang
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </section>
</main>

@endsection

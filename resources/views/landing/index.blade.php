@extends('layouts.app')
@section('title', 'Trias Laundry - Antar Jemput & Cucian Bersih Tepat Waktu')
@section('content')

@php
    $initialModal = $activeModal ?? null;
    if ($errors->hasBag('register') && $errors->register->any()) {
        $initialModal = 'register';
    } elseif ($errors->hasBag('login') && $errors->login->any()) {
        $initialModal = 'login';
    }
@endphp

<style>
    .landing-nav-link {
        color: #404040;
        transition: color 0.15s ease;
    }
    .landing-nav-link:hover,
    .landing-nav-link:focus,
    .landing-nav-link:active {
        color: #111827;
    }
    html.dark .landing-nav-link {
        color: #e5e5e5 !important;
    }
    html.dark .landing-nav-link:hover,
    html.dark .landing-nav-link:focus,
    html.dark .landing-nav-link:active {
        color: #ffffff !important;
    }
</style>

<!-- Navbar Publik -->
<header class="bg-white border-b border-neutral-300 sticky top-0 z-30">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between gap-3">
        <a href="{{ route('landing') }}" class="font-bold text-lg tracking-wider text-neutral-900 shrink-0">
            TRIAS LAUNDRY
        </a>

        <nav class="hidden md:flex items-center space-x-6 text-sm font-medium">
            <a href="#layanan" class="landing-nav-link">Layanan & Harga</a>
            <a href="#alur" class="landing-nav-link">Alur Pemesanan</a>
            <a href="#cek-status" class="landing-nav-link">Cek Status</a>
        </nav>

        <div class="flex items-center gap-2 shrink-0">
            <button type="button" data-theme-toggle onclick="toggleTheme()"
                class="px-3 py-1.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
                🌙 Mode Gelap
            </button>

            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('dashboard.index') }}"
                        class="px-3.5 py-1.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
                        Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('portal.beranda') }}"
                        class="px-3.5 py-1.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
                        Portal Pelanggan
                    </a>
                @endif
            @else
                <button type="button" onclick="openAuthModal('login')"
                    class="px-3.5 py-1.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
                    Login
                </button>
                <button type="button" onclick="openAuthModal('register')"
                    class="px-3.5 py-1.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
                    Daftar
                </button>
            @endauth
        </div>
    </div>
</header>

<!-- Hero Section -->
<section class="bg-neutral-200 border-b border-neutral-300 py-14 md:py-20 px-4">
    <div class="max-w-5xl mx-auto text-center">
        <span class="inline-block px-3 py-1 bg-white border border-neutral-300 rounded-full text-xs font-semibold text-neutral-600 mb-4">
            Jasa Laundry • Antar Jemput & Pembayaran Mudah
        </span>
        <h1 class="text-2xl md:text-4xl font-bold text-neutral-900 leading-tight mb-4">
            Cucian Bersih, Rapi, dan Wangi<br class="hidden md:inline"> Tinggal Pesan, Jemput, Lalu Bayar
        </h1>
        <p class="text-sm md:text-base text-neutral-600 max-w-2xl mx-auto mb-8">
            Buat akun untuk minta pesanan dijemput, pantau status cucianmu kapan saja, dan selesaikan pembayaran dengan jelas di Trias Laundry.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-3">
            @auth
                <a href="{{ Auth::user()->role === 'admin' ? route('dashboard.index') : route('portal.pesan') }}"
                   class="px-6 py-3 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-900 text-sm font-semibold rounded-md transition">
                    Minta Jemput Pesanan
                </a>
            @else
                <button type="button" onclick="openAuthModal('register')"
                    class="px-6 py-3 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-900 text-sm font-semibold rounded-md transition">
                    Buat Akun & Pesan
                </button>
                <button type="button" onclick="openAuthModal('login')"
                    class="px-6 py-3 bg-white hover:bg-neutral-100 border border-neutral-300 text-neutral-900 text-sm font-semibold rounded-md transition">
                    Sudah Punya Akun? Login
                </button>
            @endauth
        </div>
    </div>
</section>

<!-- Cek Status Pesanan Tanpa Login -->
<section id="cek-status" class="max-w-4xl mx-auto px-4 -mt-7 relative z-20">
    <div class="bg-white border border-neutral-300 rounded-xl shadow-sm p-5 md:p-6">
        <h2 class="text-sm font-bold text-neutral-800 mb-2">Lihat Status Pesananmu</h2>
        <form action="{{ route('landing') }}#cek-status" method="GET" class="flex flex-col sm:flex-row gap-2.5">
            <input type="text" name="kode_pesanan" value="{{ request('kode_pesanan') }}"
                aria-label="Kode Pesanan"
                class="w-full px-3.5 py-2.5 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <button type="submit" class="px-6 py-2.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-900 text-sm font-semibold rounded-md shrink-0 transition">
                Cek Status
            </button>
        </form>

        @if(request()->filled('kode_pesanan'))
            <div class="mt-4 pt-4 border-t border-neutral-200">
                @if($hasilCek)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-neutral-100 border border-neutral-300 p-4 rounded-lg text-sm">
                        <div>
                            <p class="font-bold text-neutral-900">{{ $hasilCek->kode_pesanan }} — {{ $hasilCek->user->nama }}</p>
                            <p class="text-xs text-neutral-600 mt-0.5">
                                Total Tagihan: {{ $hasilCek->total_harga > 0 ? 'Rp ' . number_format($hasilCek->total_harga, 0, ',', '.') : 'Menunggu penimbangan cucian' }}
                            </p>
                        </div>
                        <span class="inline-block px-3 py-1 bg-neutral-200 border border-neutral-300 text-neutral-900 text-xs font-semibold rounded uppercase">
                            Status: {{ $hasilCek->status }}
                        </span>
                    </div>
                @else
                    <p class="text-xs text-neutral-600 bg-neutral-100 border border-neutral-300 p-3 rounded">
                        Kode pesanan <strong>{{ request('kode_pesanan') }}</strong> belum ditemukan. Cek kembali kode pesananmu ya.
                    </p>
                @endif
            </div>
        @endif
    </div>
</section>

<!-- Daftar Layanan & Harga -->
<section id="layanan" class="max-w-6xl mx-auto px-4 py-14">
    <div class="text-center mb-8">
        <h2 class="text-xl md:text-2xl font-bold text-neutral-900">Pilihan Layanan & Harga</h2>
        <p class="text-xs md:text-sm text-neutral-600 mt-1">Tarif jelas per kilo maupun satuan, dihitung akurat setelah cucian ditimbang</p>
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
                <div class="p-5">
                    <h3 class="font-bold text-base text-neutral-900">{{ $item->nama_layanan }}</h3>
                    <p class="text-lg font-bold text-neutral-800 mt-2">
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                        <span class="text-xs font-normal text-neutral-500">/ {{ $item->satuan }}</span>
                    </p>
                    <p class="text-xs text-neutral-500 mt-1">Estimasi selesai: {{ $item->estimasi_jam }} jam</p>
                </div>
            </div>

            <div class="px-5 pb-5">
                @auth
                    <a href="{{ route('portal.pesan', ['layanan' => $item->id_layanan]) }}"
                       class="block w-full text-center py-2 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
                        Pesan Layanan Ini
                    </a>
                @else
                    <button type="button" onclick="openAuthModal('login')"
                        class="block w-full text-center py-2 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
                        Pesan Layanan Ini
                    </button>
                @endauth
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Alur Kerja Pelanggan -->
<section id="alur" class="bg-white border-t border-b border-neutral-300 py-14 px-4">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-8">
            <h2 class="text-xl md:text-2xl font-bold text-neutral-900">Alur Pesan Laundry</h2>
            <p class="text-xs md:text-sm text-neutral-600 mt-1">Cukup 4 langkah mudah dari buat akun sampai pembayaran selesai</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-center">
            <div class="border border-neutral-300 rounded-lg p-5 bg-neutral-50">
                <div class="w-8 h-8 rounded-full bg-neutral-200 border border-neutral-400 text-neutral-900 text-xs font-bold flex items-center justify-center mx-auto mb-3">1</div>
                <h3 class="font-bold text-sm text-neutral-800">Buat Akun</h3>
                <p class="text-xs text-neutral-600 mt-1">Daftar akun pelanggan dengan nama, nomor HP, dan alamat penjemputan.</p>
            </div>
            <div class="border border-neutral-300 rounded-lg p-5 bg-neutral-50">
                <div class="w-8 h-8 rounded-full bg-neutral-200 border border-neutral-400 text-neutral-900 text-xs font-bold flex items-center justify-center mx-auto mb-3">2</div>
                <h3 class="font-bold text-sm text-neutral-800">Minta Pesanan Dijemput</h3>
                <p class="text-xs text-neutral-600 mt-1">Pilih layanan yang dibutuhkan dan kirim permintaan penjemputan cucian.</p>
            </div>
            <div class="border border-neutral-300 rounded-lg p-5 bg-neutral-50">
                <div class="w-8 h-8 rounded-full bg-neutral-200 border border-neutral-400 text-neutral-900 text-xs font-bold flex items-center justify-center mx-auto mb-3">3</div>
                <h3 class="font-bold text-sm text-neutral-800">Lihat Status Pesanan</h3>
                <p class="text-xs text-neutral-600 mt-1">Pantau perkembangan cucianmu mulai dari menunggu, diproses, hingga selesai.</p>
            </div>
            <div class="border border-neutral-300 rounded-lg p-5 bg-neutral-50">
                <div class="w-8 h-8 rounded-full bg-neutral-200 border border-neutral-400 text-neutral-900 text-xs font-bold flex items-center justify-center mx-auto mb-3">4</div>
                <h3 class="font-bold text-sm text-neutral-800">Pembayaran</h3>
                <p class="text-xs text-neutral-600 mt-1">Setelah ditimbang dan dihitung totalnya, lakukan pembayaran sesuai metode tersedia.</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-neutral-200 py-8 px-4 text-center text-xs text-neutral-600">
    <p class="font-bold text-neutral-800 text-sm mb-1">TRIAS LAUNDRY</p>
    <p>Jl. Sudirman No. 12 • Buka Setiap Hari 08.00 – 21.00 WIB</p>
    <p class="mt-3 text-neutral-500">&copy; {{ date('Y') }} Trias Laundry. All rights reserved.</p>
</footer>

<!-- Template Ikon Mata SVG -->
<template id="eyeOpenIcon">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
        <circle cx="12" cy="12" r="3"/>
    </svg>
</template>
<template id="eyeClosedIcon">
    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
        <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
        <line x1="1" y1="1" x2="23" y2="23"/>
    </svg>
</template>

<!-- Modal Login & Daftar -->
<div id="authModalBackdrop" onclick="closeAuthModal()"
     class="{{ $initialModal ? '' : 'hidden' }} fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4 overflow-y-auto">

    <!-- Kotak Modal Login -->
    <div id="modalLogin" onclick="event.stopPropagation()"
         class="{{ $initialModal === 'login' ? '' : 'hidden' }} w-full max-w-md bg-white border border-neutral-300 rounded-xl shadow-xl p-6 md:p-7 my-auto">
        <div class="flex items-center justify-between pb-3 mb-4 border-b border-neutral-200">
            <div>
                <h2 class="text-lg font-bold text-neutral-900">Login Akun</h2>
                <p class="text-xs text-neutral-500">Masuk untuk pesan antar jemput & cek pesanan</p>
            </div>
            <button type="button" onclick="closeAuthModal()"
                class="px-3 py-1.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
                &larr; Kembali
            </button>
        </div>

        @if($errors->hasBag('login') && $errors->login->any())
            <div class="mb-4 p-3 bg-neutral-100 border border-neutral-400 text-neutral-800 text-xs rounded">
                {{ $errors->login->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-3.5">
            @csrf
            <input type="text" name="username" value="{{ old('username') }}" placeholder="Username" required
                class="w-full px-3.5 py-2.5 bg-white border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <div class="relative">
                <input id="loginPassword" type="password" name="password" placeholder="Password" required
                    class="w-full px-3.5 py-2.5 pr-10 bg-white border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
                <button type="button" onclick="togglePasswordVisibility('loginPassword', this)" aria-label="Lihat Password"
                    class="absolute inset-y-0 right-0 px-3 flex items-center text-neutral-500 hover:text-neutral-800">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
            <button type="submit"
                class="w-full py-2.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-900 text-sm font-semibold rounded-md transition">
                Masuk
            </button>
        </form>

        <p class="mt-4 pt-3 border-t border-neutral-200 text-center text-xs text-neutral-600">
            Belum punya akun?
            <button type="button" onclick="openAuthModal('register')" class="font-bold underline text-neutral-900">Daftar Akun</button>
        </p>
    </div>

    <!-- Kotak Modal Daftar Akun -->
    <div id="modalRegister" onclick="event.stopPropagation()"
         class="{{ $initialModal === 'register' ? '' : 'hidden' }} w-full max-w-md bg-white border border-neutral-300 rounded-xl shadow-xl p-6 md:p-7 my-auto">
        <div class="flex items-center justify-between pb-3 mb-4 border-b border-neutral-200">
            <div>
                <h2 class="text-lg font-bold text-neutral-900">Daftar Akun Baru</h2>
                <p class="text-xs text-neutral-500">Buat akun pelanggan untuk minta jemput cucian</p>
            </div>
            <button type="button" onclick="closeAuthModal()"
                class="px-3 py-1.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
                &larr; Kembali
            </button>
        </div>

        @if($errors->hasBag('register') && $errors->register->any())
            <div class="mb-4 p-3 bg-neutral-100 border border-neutral-400 text-neutral-800 text-xs rounded">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->register->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="registerPwError" class="hidden mb-3 p-2.5 bg-neutral-100 border border-neutral-400 text-neutral-800 text-xs rounded"></div>

        <form id="registerForm" action="{{ route('register.post') }}" method="POST" class="space-y-3">
            @csrf
            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama lengkap" required
                class="w-full px-3.5 py-2 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="No. HP" required
                class="w-full px-3.5 py-2 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <input type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Alamat penjemputan" required
                class="w-full px-3.5 py-2 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <input type="text" name="username" value="{{ old('username') }}" placeholder="Username" required
                class="w-full px-3.5 py-2 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">

            <div class="relative">
                <input id="registerPassword" type="password" name="password" placeholder="Password" required
                    class="w-full px-3.5 py-2 pr-10 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
                <button type="button" onclick="togglePasswordVisibility('registerPassword', this)" aria-label="Lihat Password"
                    class="absolute inset-y-0 right-0 px-3 flex items-center text-neutral-500 hover:text-neutral-800">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>

            <div class="relative">
                <input id="registerPasswordConfirm" type="password" name="password_confirmation" placeholder="Konfirmasi Password" required
                    class="w-full px-3.5 py-2 pr-10 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
                <button type="button" onclick="togglePasswordVisibility('registerPasswordConfirm', this)" aria-label="Lihat Konfirmasi Password"
                    class="absolute inset-y-0 right-0 px-3 flex items-center text-neutral-500 hover:text-neutral-800">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>

            <p class="text-[11px] text-neutral-500">
                Password harus ada huruf kapital (A–Z), mengandung huruf, dan angka.
            </p>

            <button type="submit"
                class="w-full py-2.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-900 text-sm font-semibold rounded-md transition">
                Daftar Sekarang
            </button>
        </form>

        <p class="mt-4 pt-3 border-t border-neutral-200 text-center text-xs text-neutral-600">
            Sudah punya akun?
            <button type="button" onclick="openAuthModal('login')" class="font-bold underline text-neutral-900">Login</button>
        </p>
    </div>
</div>

<script>
function openAuthModal(type) {
    const backdrop = document.getElementById('authModalBackdrop');
    const modalLogin = document.getElementById('modalLogin');
    const modalRegister = document.getElementById('modalRegister');

    backdrop.classList.remove('hidden');
    if (type === 'register') {
        modalRegister.classList.remove('hidden');
        modalLogin.classList.add('hidden');
    } else {
        modalLogin.classList.remove('hidden');
        modalRegister.classList.add('hidden');
    }
    document.body.classList.add('overflow-hidden');
}

function closeAuthModal() {
    document.getElementById('authModalBackdrop').classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
    if (window.location.pathname === '/login' || window.location.pathname === '/register') {
        window.history.replaceState({}, '', '/');
    }
}

function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    const tpl = document.getElementById(isHidden ? 'eyeClosedIcon' : 'eyeOpenIcon');
    btn.innerHTML = tpl.innerHTML;
}

document.getElementById('registerForm').addEventListener('submit', function (e) {
    const pw = document.getElementById('registerPassword').value;
    const confirmPw = document.getElementById('registerPasswordConfirm').value;
    const errBox = document.getElementById('registerPwError');

    const hasUpper = /[A-Z]/.test(pw);
    const hasLetter = /[a-zA-Z]/.test(pw);
    const hasNumber = /[0-9]/.test(pw);

    if (!hasUpper || !hasLetter || !hasNumber) {
        e.preventDefault();
        errBox.textContent = 'Password harus memiliki huruf kapital, mengandung huruf, dan angka.';
        errBox.classList.remove('hidden');
        return;
    }

    if (pw !== confirmPw) {
        e.preventDefault();
        errBox.textContent = 'Konfirmasi password tidak cocok.';
        errBox.classList.remove('hidden');
        return;
    }

    errBox.classList.add('hidden');
});

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeAuthModal();
    }
});
</script>

@endsection

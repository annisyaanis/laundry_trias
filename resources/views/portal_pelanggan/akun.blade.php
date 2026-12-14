@extends('layouts.app')
@section('title', 'Akun Saya - Trias Laundry')
@section('content')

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
                <a href="{{ route('portal.status') }}" class="hover:text-neutral-900">Status</a>
                <a href="{{ route('portal.akun') }}" class="font-semibold text-neutral-900 underline">Akun</a>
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

<main class="max-w-md mx-auto px-4 py-8">
    <div class="flex items-center justify-between gap-3 mb-5">
        <h1 class="text-xl font-bold text-neutral-900">Akun Saya</h1>
        <a href="{{ route('portal.beranda') }}"
            class="px-3.5 py-1.5 bg-neutral-200 hover:bg-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
            &larr; Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-white border border-neutral-300 text-neutral-800 text-sm rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-neutral-300 rounded-xl p-6">
        <div class="w-20 h-20 rounded-full bg-neutral-300 mx-auto mb-5 flex items-center justify-center text-2xl font-bold text-neutral-700">
            {{ strtoupper(substr($user->nama, 0, 1)) }}
        </div>

        <form action="{{ route('portal.akun.update') }}" method="POST" class="space-y-3">
            @csrf @method('PUT')
            <input type="text" name="nama" value="{{ $user->nama }}" placeholder="Nama" required
                class="w-full px-3.5 py-2 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <input type="text" name="no_hp" value="{{ $user->no_hp }}" placeholder="No. HP" required
                class="w-full px-3.5 py-2 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <input type="text" name="alamat" value="{{ $user->alamat }}" placeholder="Alamat" required
                class="w-full px-3.5 py-2 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <input type="password" name="password" placeholder="Password baru (opsional)"
                class="w-full px-3.5 py-2 border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <button type="submit"
                class="w-full py-2.5 bg-neutral-200 hover:bg-neutral-300 text-neutral-800 text-sm font-semibold rounded-md transition">
                Simpan Perubahan
            </button>
        </form>

        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit"
                class="w-full py-2.5 bg-neutral-800 hover:bg-neutral-900 text-white text-sm font-medium rounded-md transition">
                Logout
            </button>
        </form>
    </div>
</main>

@endsection

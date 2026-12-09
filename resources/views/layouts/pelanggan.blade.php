@extends('layouts.app')
@section('content')
<header class="bg-white border-b border-neutral-300 sticky top-0 z-20">
    <div class="max-w-5xl mx-auto px-4 h-14 flex items-center justify-between">
        <a href="{{ route('portal.beranda') }}" class="font-bold tracking-wider text-neutral-900">TRIAS LAUNDRY</a>
        <nav class="hidden md:flex items-center space-x-6 text-sm">
            <a href="{{ route('portal.beranda') }}" class="{{ request()->routeIs('portal.beranda') ? 'font-bold text-neutral-900 underline' : 'text-neutral-500 hover:text-neutral-800' }}">Beranda</a>
            <a href="{{ route('portal.pesan') }}" class="{{ request()->routeIs('portal.pesan') ? 'font-bold text-neutral-900 underline' : 'text-neutral-500 hover:text-neutral-800' }}">Pesan</a>
            <a href="{{ route('portal.status') }}" class="{{ request()->routeIs('portal.status') ? 'font-bold text-neutral-900 underline' : 'text-neutral-500 hover:text-neutral-800' }}">Status</a>
            <a href="{{ route('portal.akun') }}" class="{{ request()->routeIs('portal.akun') ? 'font-bold text-neutral-900 underline' : 'text-neutral-500 hover:text-neutral-800' }}">Akun</a>
        </nav>
    </div>
</header>

<main class="max-w-5xl mx-auto p-4 pb-24">
    @if(session('success'))
        <div class="mb-4 p-3 bg-neutral-200 border border-neutral-400 text-neutral-800 text-sm rounded">
            {{ session('success') }}
        </div>
    @endif
    @yield('pelanggan_content')
</main>

<nav class="md:hidden fixed bottom-0 inset-x-0 bg-white border-t border-neutral-300 grid grid-cols-4 text-center py-2 z-30 text-xs">
    <a href="{{ route('portal.beranda') }}" class="flex flex-col items-center {{ request()->routeIs('portal.beranda') ? 'font-bold text-neutral-900' : 'text-neutral-500' }}">
        <span class="w-4 h-4 mb-1 border border-current rounded-sm inline-block"></span>Beranda
    </a>
    <a href="{{ route('portal.pesan') }}" class="flex flex-col items-center {{ request()->routeIs('portal.pesan') ? 'font-bold text-neutral-900' : 'text-neutral-500' }}">
        <span class="w-4 h-4 mb-1 border border-current rounded-sm inline-block"></span>Pesan
    </a>
    <a href="{{ route('portal.status') }}" class="flex flex-col items-center {{ request()->routeIs('portal.status') ? 'font-bold text-neutral-900' : 'text-neutral-500' }}">
        <span class="w-4 h-4 mb-1 border border-current rounded-sm inline-block"></span>Status
    </a>
    <a href="{{ route('portal.akun') }}" class="flex flex-col items-center {{ request()->routeIs('portal.akun') ? 'font-bold text-neutral-900' : 'text-neutral-500' }}">
        <span class="w-4 h-4 mb-1 border border-current rounded-sm inline-block"></span>Akun
    </a>
</nav>
@endsection
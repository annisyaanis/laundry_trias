@extends('layouts.app')
@section('title', 'Admin - Trias Laundry')
@section('content')
<div class="min-h-screen flex flex-col md:flex-row overflow-x-hidden">
    <!-- Topbar Mobile -->
    <header class="md:hidden bg-white border-b border-neutral-300 px-3.5 py-3 flex items-center justify-between gap-2 sticky top-0 z-30 no-print">
        <span class="font-bold text-sm tracking-wider text-neutral-900">TRIAS LAUNDRY</span>
        <div class="flex items-center gap-1.5">
            <button type="button" data-theme-toggle onclick="toggleTheme()"
                class="px-2.5 py-1.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
                🌙 Mode Gelap
            </button>
            <button type="button" onclick="toggleMobileAdminMenu()"
                class="px-3 py-1.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-900 text-xs font-semibold rounded-md transition">
                Menu
            </button>
        </div>
    </header>

    <!-- Dropdown Navigasi Mobile -->
    <div id="mobileAdminDrawer" class="hidden md:hidden bg-white border-b border-neutral-300 px-3.5 py-3 space-y-2 no-print">
        <nav class="grid grid-cols-2 gap-1.5 text-xs">
            <a href="{{ route('dashboard.index') }}"
               class="px-3 py-2 rounded-md border {{ request()->routeIs('dashboard.*') ? 'bg-neutral-200 border-neutral-400 font-semibold text-neutral-900' : 'border-neutral-200 text-neutral-700' }}">
                Dashboard
            </a>
            <a href="{{ route('pelanggan.index') }}"
               class="px-3 py-2 rounded-md border {{ request()->routeIs('pelanggan.*') ? 'bg-neutral-200 border-neutral-400 font-semibold text-neutral-900' : 'border-neutral-200 text-neutral-700' }}">
                Pelanggan
            </a>
            <a href="{{ route('layanan.index') }}"
               class="px-3 py-2 rounded-md border {{ request()->routeIs('layanan.*') ? 'bg-neutral-200 border-neutral-400 font-semibold text-neutral-900' : 'border-neutral-200 text-neutral-700' }}">
                Layanan, Harga
            </a>
            <a href="{{ route('kasir.index') }}"
               class="px-3 py-2 rounded-md border {{ request()->routeIs('kasir.*') ? 'bg-neutral-200 border-neutral-400 font-semibold text-neutral-900' : 'border-neutral-200 text-neutral-700' }}">
                Kasir
            </a>
            <a href="{{ route('transaksi.index') }}"
               class="px-3 py-2 rounded-md border {{ request()->routeIs('transaksi.*') ? 'bg-neutral-200 border-neutral-400 font-semibold text-neutral-900' : 'border-neutral-200 text-neutral-700' }}">
                Data Transaksi
            </a>
            <a href="{{ route('laporan.index') }}"
               class="px-3 py-2 rounded-md border {{ request()->routeIs('laporan.*') ? 'bg-neutral-200 border-neutral-400 font-semibold text-neutral-900' : 'border-neutral-200 text-neutral-700' }}">
                Laporan
            </a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="pt-1">
            @csrf
            <button type="submit"
                class="w-full py-2 px-3 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md text-center transition">
                Logout
            </button>
        </form>
    </div>

    <!-- Sidebar Desktop -->
    <aside class="hidden md:flex md:w-60 bg-white border-r border-neutral-300 p-4 flex-col justify-between shrink-0 no-print">
        <div>
            <div class="font-bold text-lg tracking-wider text-neutral-900 mb-6 px-2">
                TRIAS LAUNDRY
            </div>

            <nav class="space-y-1 text-sm">
                <a href="{{ route('dashboard.index') }}"
                   class="block px-3 py-2 rounded-md border transition {{ request()->routeIs('dashboard.*') ? 'bg-neutral-200 border-neutral-400 font-semibold text-neutral-900' : 'border-transparent text-neutral-700 hover:bg-neutral-100' }}">
                    Dashboard
                </a>
                <a href="{{ route('pelanggan.index') }}"
                   class="block px-3 py-2 rounded-md border transition {{ request()->routeIs('pelanggan.*') ? 'bg-neutral-200 border-neutral-400 font-semibold text-neutral-900' : 'border-transparent text-neutral-700 hover:bg-neutral-100' }}">
                    Pelanggan
                </a>
                <a href="{{ route('layanan.index') }}"
                   class="block px-3 py-2 rounded-md border transition {{ request()->routeIs('layanan.*') ? 'bg-neutral-200 border-neutral-400 font-semibold text-neutral-900' : 'border-transparent text-neutral-700 hover:bg-neutral-100' }}">
                    Layanan, Harga
                </a>
                <a href="{{ route('kasir.index') }}"
                   class="block px-3 py-2 rounded-md border transition {{ request()->routeIs('kasir.*') ? 'bg-neutral-200 border-neutral-400 font-semibold text-neutral-900' : 'border-transparent text-neutral-700 hover:bg-neutral-100' }}">
                    Kasir
                </a>
                <a href="{{ route('transaksi.index') }}"
                   class="block px-3 py-2 rounded-md border transition {{ request()->routeIs('transaksi.*') ? 'bg-neutral-200 border-neutral-400 font-semibold text-neutral-900' : 'border-transparent text-neutral-700 hover:bg-neutral-100' }}">
                    Data Transaksi
                </a>
                <a href="{{ route('laporan.index') }}"
                   class="block px-3 py-2 rounded-md border transition {{ request()->routeIs('laporan.*') ? 'bg-neutral-200 border-neutral-400 font-semibold text-neutral-900' : 'border-transparent text-neutral-700 hover:bg-neutral-100' }}">
                    Laporan
                </a>
            </nav>
        </div>

        <div class="pt-4 mt-6 border-t border-neutral-200 space-y-2">
            <button type="button" data-theme-toggle onclick="toggleTheme()"
                class="w-full py-2 px-3 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md text-left transition">
                🌙 Mode Gelap
            </button>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full py-2 px-3 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md text-left transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama Admin -->
    <main class="flex-1 min-w-0 p-3 sm:p-4 md:p-6">
        @if(session('success'))
            <div class="mb-4 p-3.5 bg-white border border-neutral-300 text-neutral-800 text-sm rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3.5 bg-white border border-neutral-400 text-neutral-800 text-sm rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="bg-white border border-neutral-300 rounded-xl p-3.5 sm:p-4 md:p-6 min-w-0">
            @yield('admin_content')
        </div>
    </main>
</div>

<script>
function toggleMobileAdminMenu() {
    const drawer = document.getElementById('mobileAdminDrawer');
    if (drawer) {
        drawer.classList.toggle('hidden');
    }
}
</script>
@endsection
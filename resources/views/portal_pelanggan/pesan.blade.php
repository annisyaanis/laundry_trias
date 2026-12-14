@extends('layouts.app')
@section('title', 'Pesan Laundry - Trias Laundry')
@section('content')

<!-- Navbar Portal Pelanggan -->
<header class="bg-white border-b border-neutral-300 sticky top-0 z-30">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between gap-3">
        <a href="{{ route('portal.beranda') }}" class="font-bold text-lg tracking-wider text-neutral-900">
            TRIAS LAUNDRY
        </a>

        <div class="flex items-center gap-4 md:gap-6 text-sm">
            <nav class="flex items-center gap-4 md:gap-6 text-neutral-600">
                <a href="{{ route('portal.beranda') }}" class="hover:text-neutral-900">Beranda</a>
                <a href="{{ route('portal.pesan') }}" class="font-semibold text-neutral-900 underline">Pesan</a>
                <a href="{{ route('portal.status') }}" class="hover:text-neutral-900">Status</a>
                <a href="{{ route('portal.akun') }}" class="hover:text-neutral-900">Akun</a>
            </nav>

            <button type="button" data-theme-toggle onclick="toggleTheme()"
                class="px-3 py-1.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
                🌙 Mode Gelap
            </button>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit"
                    class="px-3 py-1.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>

<main class="max-w-2xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between gap-3 mb-5">
        <h1 class="text-xl font-bold text-neutral-900">Pemesanan</h1>
        <a href="{{ route('portal.beranda') }}"
            class="px-3.5 py-1.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-800 text-xs font-semibold rounded-md transition">
            &larr; Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="mb-4 p-3 bg-neutral-100 border border-neutral-400 text-neutral-800 text-sm rounded-lg">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="bg-white border border-neutral-300 rounded-xl p-6">
        <form action="{{ route('portal.pesan.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-neutral-700 mb-1">Tanggal Pesanan / Jemput</label>
                <input type="datetime-local" name="tgl_pesan"
                    value="{{ old('tgl_pesan', now()->format('Y-m-d\TH:i')) }}" required
                    class="w-full px-3.5 py-2.5 bg-white border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            </div>

            <div id="layanan-wrapper" class="space-y-2.5">
                <div class="flex items-center gap-2">
                    <select name="id_layanan[]" required
                        class="w-full px-3.5 py-2.5 bg-white border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
                        <option value="">Pilih layanan...</option>
                        @foreach($layanan as $item)
                            <option value="{{ $item->id_layanan }}"
                                {{ (string) request('layanan') === (string) $item->id_layanan ? 'selected' : '' }}>
                                {{ $item->nama_layanan }} — Rp {{ number_format($item->harga, 0, ',', '.') }} / {{ $item->satuan }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <button type="button" onclick="tambahLayanan()"
                class="text-xs font-semibold text-neutral-700 hover:text-neutral-900">
                + Tambah layanan lain
            </button>

            <div>
                <input type="text" name="catatan" value="{{ old('catatan') }}" placeholder="Catatan (opsional, misal: sprei/selimut/jaket)"
                    class="w-full px-3.5 py-2.5 bg-white border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            </div>

            <p class="text-xs italic text-neutral-500">
                Total harga dihitung setelah ditimbang
            </p>

            <button type="submit"
                class="w-full py-2.5 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-900 text-sm font-semibold rounded-md transition">
                Kirim Pesanan
            </button>
        </form>
    </div>
</main>

<script>
function tambahLayanan() {
    const wrapper = document.getElementById('layanan-wrapper');
    const row = document.createElement('div');
    row.className = 'flex items-center gap-2';
    row.innerHTML = `
        <select name="id_layanan[]" required
            class="w-full px-3.5 py-2.5 bg-white border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            <option value="">Pilih layanan...</option>
            @foreach($layanan as $item)
                <option value="{{ $item->id_layanan }}">
                    {{ $item->nama_layanan }} — Rp {{ number_format($item->harga, 0, ',', '.') }} / {{ $item->satuan }}
                </option>
            @endforeach
        </select>
        <button type="button" onclick="this.parentElement.remove()"
            class="px-3 py-2.5 bg-neutral-200 hover:bg-neutral-300 text-neutral-700 text-xs font-semibold rounded-md">
            Hapus
        </button>
    `;
    wrapper.appendChild(row);
}
</script>

@endsection

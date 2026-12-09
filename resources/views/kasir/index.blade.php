@extends('layouts.admin')
@section('title', 'Kasir - Trias Laundry')
@section('admin_content')
@php
    $daftarPesananUrut = $pesananMasuk->sortBy('id_pesanan')->values();
    $defaultTglKasir = ($selectedPesanan && $selectedPesanan->tgl_pesan)
        ? \Carbon\Carbon::parse($selectedPesanan->tgl_pesan)->format('Y-m-d\TH:i')
        : now()->format('Y-m-d\TH:i');
@endphp

<div class="flex flex-wrap items-center justify-between gap-2 mb-4">
    <h1 class="text-lg font-bold text-neutral-800">Kasir</h1>
    <div class="flex gap-2 text-xs">
        <a href="{{ route('kasir.index') }}"
           class="px-3 py-1.5 rounded-md font-semibold {{ !$modeLangsung ? 'bg-neutral-800 text-white' : 'bg-neutral-200 text-neutral-800' }}">
            Pesanan Pelanggan ({{ $daftarPesananUrut->count() }})
        </a>
        <a href="{{ route('kasir.index', ['langsung' => 1]) }}"
           class="px-3 py-1.5 rounded-md font-semibold {{ $modeLangsung ? 'bg-neutral-800 text-white' : 'bg-neutral-200 text-neutral-800' }}">
            + Transaksi Langsung
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-4">
        @if(!$modeLangsung)
            <div class="p-3.5 bg-neutral-100 border border-neutral-300 rounded-lg space-y-2.5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-bold text-neutral-800">Pesanan Masuk dari Pelanggan:</span>
                    <form method="GET" action="{{ route('kasir.index') }}" class="flex gap-1.5">
                        <input type="text" name="kode" value="{{ request('kode') }}" aria-label="Cari kode atau nama"
                            class="px-2.5 py-1 bg-white border border-neutral-300 rounded text-xs focus:outline-none focus:border-neutral-600">
                        <button type="submit" class="px-3 py-1 bg-neutral-700 text-white text-xs rounded">Cari</button>
                    </form>
                </div>

                @if($daftarPesananUrut->count() > 0)
                    <div class="flex flex-wrap gap-2">
                        @foreach($daftarPesananUrut as $idx => $pm)
                            @php $isAktif = $selectedPesanan && $selectedPesanan->id_pesanan == $pm->id_pesanan; @endphp
                            <a href="{{ route('kasir.index', ['id_pesanan' => $pm->id_pesanan]) }}"
                               class="px-3 py-1.5 rounded-md text-xs border transition {{ $isAktif ? 'bg-neutral-800 text-white border-neutral-800 font-semibold' : 'bg-white text-neutral-800 border-neutral-300 hover:bg-neutral-200' }}">
                                {{ $idx + 1 }}. {{ $pm->kode_pesanan }} — {{ $pm->user->nama }}
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-neutral-500">Belum ada pesanan pelanggan baru. Gunakan tombol <strong>+ Transaksi Langsung</strong> jika pelanggan datang langsung.</p>
                @endif
            </div>
        @endif

        <form id="formKasir" action="{{ route('kasir.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" id="actionTypeInput" name="action_type" value="simpan">

            @if(!$modeLangsung && $selectedPesanan)
                <input type="hidden" name="id_pesanan" value="{{ $selectedPesanan->id_pesanan }}">
                <div class="p-3.5 bg-neutral-50 border border-neutral-300 rounded-lg text-sm space-y-1">
                    <div class="flex items-center justify-between">
                        <span><strong>Kode:</strong> {{ $selectedPesanan->kode_pesanan }}</span>
                        <span class="px-2 py-0.5 bg-neutral-200 text-neutral-800 text-xs rounded capitalize font-semibold">
                            {{ $selectedPesanan->status }}
                        </span>
                    </div>
                    <div><strong>Pelanggan:</strong> {{ $selectedPesanan->user->nama }} ({{ $selectedPesanan->user->no_hp }})</div>
                    <div><strong>Alamat:</strong> {{ $selectedPesanan->user->alamat }}</div>
                    @if($selectedPesanan->catatan)
                        <div class="text-xs text-neutral-600"><strong>Catatan:</strong> {{ $selectedPesanan->catatan }}</div>
                    @endif
                </div>
            @else
                <div>
                    <label class="block text-xs font-semibold text-neutral-700 mb-1">Pilih Pelanggan (Transaksi Langsung):</label>
                    <select name="id_user" required class="w-full px-3 py-2 bg-white border border-neutral-300 rounded-md text-sm">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($pelangganList as $plg)
                            <option value="{{ $plg->id_user }}">{{ $plg->nama }} ({{ $plg->no_hp }})</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-neutral-700 mb-1">Tanggal Pesanan:</label>
                <input type="datetime-local" name="tgl_pesan"
                    value="{{ old('tgl_pesan', $defaultTglKasir) }}" required
                    class="w-full px-3 py-2 bg-white border border-neutral-300 rounded-md text-sm focus:outline-none focus:border-neutral-600">
            </div>

            <div class="border border-neutral-300 rounded-lg overflow-hidden">
                <table class="w-full text-left text-sm border-collapse">
                    <thead class="bg-neutral-200 border-b border-neutral-300">
                        <tr>
                            <th class="p-2.5">Layanan</th>
                            <th class="p-2.5 w-32">Berat / Jumlah</th>
                            <th class="p-2.5">Total Harga</th>
                            <th class="p-2.5 w-10"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200" id="bodyKasir">
                        @if(!$modeLangsung && $selectedPesanan && $selectedPesanan->details->count() > 0)
                            @foreach($selectedPesanan->details as $det)
                            <tr>
                                <td class="p-2">
                                    <select name="id_layanan[]" onchange="hitungTotal()" class="layanan-select w-full px-2 py-1.5 border border-neutral-300 rounded text-sm">
                                        @foreach($layananList as $l)
                                            <option value="{{ $l->id_layanan }}" data-harga="{{ $l->harga }}" {{ $det->id_layanan == $l->id_layanan ? 'selected' : '' }}>
                                                {{ $l->nama_layanan }} (Rp {{ number_format($l->harga, 0, ',', '.') }}/{{ $l->satuan }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="p-2">
                                    <input type="number" step="0.1" min="0.1" name="jumlah[]"
                                        value="{{ $det->jumlah > 0 ? $det->jumlah : '' }}"
                                        oninput="hitungTotal()" autofocus required
                                        class="jumlah-input w-full px-2 py-1.5 border border-neutral-300 rounded text-sm">
                                </td>
                                <td class="p-2 subtotal-text font-medium">Rp 0</td>
                                <td class="p-2 text-center">
                                    <button type="button" onclick="this.closest('tr').remove(); hitungTotal();" class="text-xs text-neutral-500">X</button>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td class="p-2">
                                    <select name="id_layanan[]" onchange="hitungTotal()" class="layanan-select w-full px-2 py-1.5 border border-neutral-300 rounded text-sm">
                                        @foreach($layananList as $l)
                                            <option value="{{ $l->id_layanan }}" data-harga="{{ $l->harga }}">
                                                {{ $l->nama_layanan }} (Rp {{ number_format($l->harga, 0, ',', '.') }}/{{ $l->satuan }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="p-2">
                                    <input type="number" step="0.1" min="0.1" name="jumlah[]" oninput="hitungTotal()" required
                                        class="jumlah-input w-full px-2 py-1.5 border border-neutral-300 rounded text-sm">
                                </td>
                                <td class="p-2 subtotal-text font-medium">Rp 0</td>
                                <td class="p-2 text-center"></td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <button type="button" onclick="tambahBarisKasir()" class="text-xs font-semibold text-neutral-700 hover:text-neutral-900">
                + Tambah layanan
            </button>

            <button type="button" onclick="konfirmasiAksiKasir('simpan')"
                class="w-full py-2.5 bg-neutral-600 hover:bg-neutral-700 text-white text-sm font-medium rounded-md">
                Simpan Pesanan
            </button>
    </div>

    <div>
        <div class="border border-neutral-300 rounded-lg p-4 bg-neutral-50 space-y-4">
            <div class="font-bold text-base text-neutral-800">
                Total Harga: <span id="grandTotalText">Rp 0</span>
            </div>

            <select id="metodeBayar" name="metode" class="w-full px-3 py-2 bg-white border border-neutral-300 rounded-md text-sm">
                <option value="tunai">Tunai</option>
                <option value="transfer">Transfer</option>
                <option value="qris">QRIS</option>
            </select>

            <button type="button" onclick="konfirmasiAksiKasir('bayar')"
                class="w-full py-2.5 bg-neutral-700 hover:bg-neutral-800 text-white text-sm font-medium rounded-md">
                Bayar dan Cetak Nota
            </button>
        </div>
        </form>
    </div>
</div>

<script>
function hitungTotal() {
    let grandTotal = 0;
    document.querySelectorAll('#bodyKasir tr').forEach(row => {
        const select = row.querySelector('.layanan-select');
        const qtyInput = row.querySelector('.jumlah-input');
        const harga = parseFloat(select.options[select.selectedIndex].dataset.harga || 0);
        const qty = parseFloat(qtyInput.value || 0);
        const subtotal = harga * qty;
        grandTotal += subtotal;
        row.querySelector('.subtotal-text').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    });
    document.getElementById('grandTotalText').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
}

function tambahBarisKasir() {
    const tbody = document.getElementById('bodyKasir');
    const firstRow = tbody.querySelector('tr');
    const clone = firstRow.cloneNode(true);
    clone.querySelector('.jumlah-input').value = '';
    clone.querySelector('.subtotal-text').textContent = 'Rp 0';
    clone.lastElementChild.innerHTML = '<button type="button" onclick="this.closest(\'tr\').remove(); hitungTotal();" class="text-xs text-neutral-500">X</button>';
    tbody.appendChild(clone);
}

function konfirmasiAksiKasir(aksi) {
    const form = document.getElementById('formKasir');
    if (!form.reportValidity()) return;

    const totalText = document.getElementById('grandTotalText').textContent;
    const metode = document.getElementById('metodeBayar').value.toUpperCase();

    const pesan = aksi === 'bayar'
        ? `Yakin ingin memproses PEMBAYARAN (${metode}) sebesar ${totalText} dan mencetak nota?`
        : `Yakin ingin SIMPAN data timbangan/pesanan dengan total ${totalText}?`;

    if (confirm(pesan)) {
        document.getElementById('actionTypeInput').value = aksi;
        form.submit();
    }
}

document.addEventListener('DOMContentLoaded', hitungTotal);
</script>
@endsection
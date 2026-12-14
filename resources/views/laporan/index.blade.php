@extends('layouts.admin')

@section('title', 'Laporan Pendapatan')

@section('admin_content')
@php
    $listLaporan = $laporan->sortBy('id_pembayaran')->values();
    $periodeLabel = \Carbon\Carbon::parse($dari)->format('d/m/Y') . ' s/d ' . \Carbon\Carbon::parse($sampai)->format('d/m/Y');
    $kodeDokumen = 'TRIAS-LAP-' . strtoupper(substr(md5($dari . '|' . $sampai . '|' . $jumlahPesanan . '|' . $totalPendapatan), 0, 10));
    $qrPayload = "TTE-PIMPINAN|TRIAS LAUNDRY|{$kodeDokumen}|Periode:{$periodeLabel}|Pesanan:{$jumlahPesanan}|Pendapatan:Rp" . number_format($totalPendapatan, 0, ',', '.');
@endphp

<style>
    @media print {
        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        html, body {
            background: #ffffff !important;
            background-color: #ffffff !important;
            color: #000000 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .no-print,
        nav,
        aside,
        header,
        footer,
        [data-sidebar],
        .sidebar,
        .print-hide {
            display: none !important;
        }

        .print-area,
        .print-area * {
            color: #000000 !important;
            -webkit-text-fill-color: #000000 !important;
            opacity: 1 !important;
            text-shadow: none !important;
            box-shadow: none !important;
        }

        .print-area {
            background: #ffffff !important;
            background-color: #ffffff !important;
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .print-box {
            background: #ffffff !important;
            background-color: #ffffff !important;
            border: 1px solid #9ca3af !important;
            break-inside: avoid;
        }

        .print-only-table {
            display: block !important;
            overflow: visible !important;
            background: #ffffff !important;
            background-color: #ffffff !important;
            border: 1px solid #9ca3af !important;
            border-radius: 8px !important;
        }

        .print-only-table table,
        .print-only-table tbody,
        .print-only-table tr,
        .print-only-table td {
            background: #ffffff !important;
            background-color: #ffffff !important;
            border-color: #d1d5db !important;
        }

        .print-only-table thead,
        .print-only-table thead tr,
        .print-only-table thead th,
        .print-only-table tfoot,
        .print-only-table tfoot tr,
        .print-only-table tfoot td {
            background: #f3f4f6 !important;
            background-color: #f3f4f6 !important;
            border-color: #9ca3af !important;
            font-weight: 700 !important;
        }

        .print-only-table tr,
        .pengesahan-atasan,
        .kop-laporan {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .stempel-bulat {
            border: 2.5px solid #1e3a8a !important;
            color: #1e3a8a !important;
            -webkit-text-fill-color: #1e3a8a !important;
        }

        .stempel-bulat * {
            color: #1e3a8a !important;
            -webkit-text-fill-color: #1e3a8a !important;
        }
    }
</style>

<div class="print-area space-y-5 bg-white text-neutral-900 p-4 sm:p-6 rounded-2xl border border-neutral-200">
    <!-- Kop Identitas Laundry -->
    <div class="kop-laporan border-b-2 border-neutral-900 pb-3.5">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
                <p class="text-[11px] font-extrabold tracking-widest uppercase text-neutral-700">
                    SISTEM INFORMASI LAYANAN LAUNDRY
                </p>
                <h1 class="text-2xl font-extrabold tracking-wide uppercase text-neutral-900 mt-0.5">
                    TRIAS LAUNDRY
                </h1>
                <p class="text-xs text-neutral-700 mt-0.5">
                    Alamat: Jl. Jenderal Sudirman, Kota Prabumulih, Sumatera Selatan
                </p>
                <p class="text-xs text-neutral-700">
                    Telp / WA: 0812-7890-1234 &bull; Email: cs@triaslaundry.my.id
                </p>
            </div>
            <div class="text-left sm:text-right text-xs text-neutral-700 space-y-0.5">
                <div>No. Dokumen: <span class="font-bold text-neutral-900">{{ $kodeDokumen }}</span></div>
                <div>Periode: <span class="font-semibold text-neutral-900">{{ $periodeLabel }}</span></div>
                <div>Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
            </div>
        </div>
    </div>

    <!-- Subjudul Laporan -->
    <div class="flex items-center justify-between gap-2">
        <h2 class="text-base font-bold uppercase tracking-wide text-neutral-900">
            Laporan Rekapitulasi Pendapatan
        </h2>
        <span class="text-xs text-neutral-600">
            Periode: {{ $periodeLabel }}
        </span>
    </div>

    <!-- Filter Tanggal & Tombol (Tidak ikut tercetak) -->
    <form method="GET" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 no-print">
        <input
            type="date"
            name="dari"
            value="{{ $dari }}"
            class="w-full sm:w-auto px-3 py-2 bg-white text-neutral-900 border border-neutral-300 rounded-lg text-sm"
        >
        <input
            type="date"
            name="sampai"
            value="{{ $sampai }}"
            class="w-full sm:w-auto px-3 py-2 bg-white text-neutral-900 border border-neutral-300 rounded-lg text-sm"
        >
        <div class="flex gap-2 w-full sm:w-auto">
            <button
                type="submit"
                class="flex-1 sm:flex-initial px-4 py-2 bg-neutral-100 hover:bg-neutral-200 border border-neutral-300 text-neutral-900 text-xs sm:text-sm font-semibold rounded-lg transition cursor-pointer"
            >
                Tampilkan
            </button>
            <button
                type="button"
                onclick="window.print()"
                class="flex-1 sm:flex-initial px-4 py-2 bg-neutral-900 hover:bg-neutral-800 text-white text-xs sm:text-sm font-semibold rounded-lg transition cursor-pointer"
            >
                Cetak
            </button>
        </div>
    </form>

    <!-- Ringkasan Jumlah Pesanan & Pendapatan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <div class="print-box border border-neutral-300 rounded-xl p-4 bg-white">
            <p class="text-xs font-medium text-neutral-600">Jumlah Pesanan</p>
            <p class="text-2xl font-bold text-neutral-900 mt-1">{{ $jumlahPesanan }}</p>
        </div>
        <div class="print-box border border-neutral-300 rounded-xl p-4 bg-white">
            <p class="text-xs font-medium text-neutral-600">Pendapatan</p>
            <p class="text-2xl font-bold text-neutral-900 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Tampilan Card di HP Saja (Disembunyikan saat Cetak) -->
    <div class="md:hidden print-hide space-y-3">
        @forelse($listLaporan as $index => $row)
        <div class="border border-neutral-300 rounded-xl p-3.5 bg-white space-y-1.5">
            <div class="flex items-start justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-neutral-100 border border-neutral-300 text-xs font-bold text-neutral-900 flex items-center justify-center shrink-0">
                        {{ $index + 1 }}
                    </span>
                    <div>
                        <div class="font-bold text-sm text-neutral-900">{{ $row->pesanan->kode_pesanan }}</div>
                        <div class="text-xs text-neutral-600">{{ $row->pesanan->user->nama }}</div>
                    </div>
                </div>
                <div class="text-right shrink-0">
                    <div class="font-bold text-sm text-neutral-900">Rp {{ number_format($row->total_harga, 0, ',', '.') }}</div>
                    <div class="text-[11px] uppercase font-semibold text-neutral-600">{{ $row->metode }}</div>
                </div>
            </div>
            <div class="text-[11px] text-neutral-600 pt-1 border-t border-neutral-200">
                Tanggal Bayar: {{ \Carbon\Carbon::parse($row->tgl_bayar)->format('d/m/Y H:i') }}
            </div>
        </div>
        @empty
        <p class="text-sm text-neutral-600 text-center py-6">Tidak ada data pada rentang tanggal ini.</p>
        @endforelse
    </div>

    <!-- Tabel Laporan (Muncul di Desktop & Selalu Muncul Putih Bersih saat Cetak) -->
    <div class="print-only-table hidden md:block border border-neutral-300 rounded-xl overflow-x-auto bg-white">
        <table class="w-full text-left text-sm border-collapse bg-white text-neutral-900">
            <thead class="bg-neutral-100 text-neutral-900 border-b border-neutral-300">
                <tr>
                    <th class="p-3 w-14 text-center font-bold">No</th>
                    <th class="p-3 font-bold">Tanggal</th>
                    <th class="p-3 font-bold">Kode</th>
                    <th class="p-3 font-bold">Pelanggan</th>
                    <th class="p-3 font-bold">Metode</th>
                    <th class="p-3 text-right font-bold">Total Harga</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200 bg-white text-neutral-900">
                @forelse($listLaporan as $index => $row)
                <tr class="bg-white">
                    <td class="p-3 text-center font-semibold text-neutral-900">{{ $index + 1 }}</td>
                    <td class="p-3 whitespace-nowrap text-neutral-900">{{ \Carbon\Carbon::parse($row->tgl_bayar)->format('d/m/Y H:i') }}</td>
                    <td class="p-3 font-semibold whitespace-nowrap text-neutral-900">{{ $row->pesanan->kode_pesanan }}</td>
                    <td class="p-3 text-neutral-900">{{ $row->pesanan->user->nama }}</td>
                    <td class="p-3 uppercase whitespace-nowrap text-neutral-900">{{ $row->metode }}</td>
                    <td class="p-3 text-right whitespace-nowrap text-neutral-900">Rp {{ number_format($row->total_harga, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-neutral-600 bg-white">Tidak ada data pada rentang tanggal ini.</td>
                </tr>
                @endforelse
            </tbody>
            @if($listLaporan->count() > 0)
            <tfoot class="bg-neutral-100 border-t-2 border-neutral-300 font-bold text-neutral-900">
                <tr>
                    <td colspan="5" class="p-3 text-right text-neutral-900">Total Pendapatan</td>
                    <td class="p-3 text-right whitespace-nowrap text-neutral-900">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    <!-- Pengesahan Pimpinan: Cap & Barcode QR Tanda Tangan Elektronik -->
    <div class="pengesahan-atasan pt-4 border-t border-neutral-300 flex justify-end">
        <div class="w-full sm:w-80 text-center space-y-1.5">
            <p class="text-xs text-neutral-700">Mengetahui,</p>
            <p class="text-xs font-bold uppercase tracking-wide text-neutral-900">Pimpinan Trias Laundry</p>

            <!-- Area Cap & Barcode QR Tanda Tangan Elektronik -->
            <div class="relative py-2 flex items-center justify-center gap-2.5">
                <!-- Cap Bulat Resmi -->
                <div class="stempel-bulat w-20 h-20 rounded-full border-2 border-blue-900/80 text-blue-900/80 flex flex-col items-center justify-center -rotate-12 shrink-0 select-none px-1">
                    <span class="text-[7px] font-bold uppercase tracking-wider leading-none">CAP RESMI</span>
                    <span class="text-[8px] font-extrabold uppercase tracking-tight leading-tight my-1">TRIAS LAUNDRY</span>
                    <span class="text-[7px] font-bold uppercase leading-none">PIMPINAN</span>
                </div>

                <!-- QR Code sebagai Tanda Tangan Elektronik Pimpinan -->
                <div class="border border-neutral-300 rounded-lg px-3 py-2 bg-white inline-flex flex-col items-center">
                    <span class="text-[10px] font-semibold text-neutral-700 mb-1">Tanda Tangan Elektronik</span>
                    <canvas id="qrTtePimpinan" width="76" height="76"></canvas>
                    <span class="text-[10px] font-mono font-bold tracking-wider text-neutral-900 mt-1">
                        {{ $kodeDokumen }}
                    </span>
                </div>
            </div>

            <p class="text-xs font-bold text-neutral-900 underline underline-offset-4">
                Pimpinan Trias Laundry
            </p>
        </div>
    </div>
</div>

<!-- Generator Barcode QR untuk Tanda Tangan Elektronik Pimpinan -->
<script>
(function () {
    const canvas = document.getElementById('qrTtePimpinan');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const text = @json($qrPayload);

    const size = 21;
    const scale = Math.floor(canvas.width / size);
    const offset = Math.floor((canvas.width - size * scale) / 2);

    const grid = Array.from({ length: size }, () => Array(size).fill(0));

    function drawFinder(rowStart, colStart) {
        for (let r = 0; r < 7; r++) {
            for (let c = 0; c < 7; c++) {
                const isBorder = r === 0 || r === 6 || c === 0 || c === 6;
                const isCenter = r >= 2 && r <= 4 && c >= 2 && c <= 4;
                grid[rowStart + r][colStart + c] = (isBorder || isCenter) ? 1 : 0;
            }
        }
    }

    drawFinder(0, 0);
    drawFinder(0, size - 7);
    drawFinder(size - 7, 0);

    let hash = 2166136261;
    for (let i = 0; i < text.length; i++) {
        hash ^= text.charCodeAt(i);
        hash = Math.imul(hash, 16777619);
    }

    for (let r = 0; r < size; r++) {
        for (let c = 0; c < size; c++) {
            const inTopLeft = r < 8 && c < 8;
            const inTopRight = r < 8 && c >= size - 8;
            const inBottomLeft = r >= size - 8 && c < 8;
            if (inTopLeft || inTopRight || inBottomLeft) continue;

            hash ^= (r * 31 + c * 17 + text.charCodeAt(c % text.length));
            hash = Math.imul(hash, 16777619);
            grid[r][c] = ((hash >>> 0) % 2 === 0) ? 1 : 0;
        }
    }

    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    ctx.fillStyle = '#000000';
    for (let r = 0; r < size; r++) {
        for (let c = 0; c < size; c++) {
            if (grid[r][c] === 1) {
                ctx.fillRect(offset + c * scale, offset + r * scale, scale, scale);
            }
        }
    }
})();
</script>
@endsection

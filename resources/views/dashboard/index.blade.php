@extends('layouts.admin')
@section('title', 'Dashboard Admin - Trias Laundry')
@section('admin_content')
@php
    $rekapStatusText = collect($statusCounts ?? [])
        ->map(fn($jml, $st) => "{$st}: {$jml}")
        ->implode(' | ');
@endphp

<div class="flex flex-wrap items-center justify-between gap-2 mb-2">
    <h1 class="text-lg font-bold text-neutral-800 dark:text-neutral-100">Dashboard</h1>
    <span class="text-xs text-neutral-500 dark:text-neutral-400">
        Total Pesanan: <strong class="text-neutral-800 dark:text-neutral-200">{{ $totalPesanan ?? 0 }}</strong>
    </span>
</div>

@if(!empty($rekapStatusText))
    <p class="text-[11px] text-neutral-500 dark:text-neutral-400 mb-4">
        Rincian status di database: {{ $rekapStatusText }}
    </p>
@endif

<!-- Ringkasan Angka (Bernomor 1 - 5) -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
    <div class="border border-neutral-300 dark:border-neutral-700 rounded-lg p-4 bg-neutral-50 dark:bg-neutral-900">
        <div class="flex items-center justify-between text-xs text-neutral-500 dark:text-neutral-400">
            <span>Menunggu</span>
            <span class="font-bold text-amber-500">#1</span>
        </div>
        <p class="text-xl font-bold text-neutral-800 dark:text-neutral-100 mt-1">{{ $menunggu }}</p>
    </div>
    <div class="border border-neutral-300 dark:border-neutral-700 rounded-lg p-4 bg-neutral-50 dark:bg-neutral-900">
        <div class="flex items-center justify-between text-xs text-neutral-500 dark:text-neutral-400">
            <span>Diproses</span>
            <span class="font-bold text-sky-500">#2</span>
        </div>
        <p class="text-xl font-bold text-neutral-800 dark:text-neutral-100 mt-1">{{ $diproses }}</p>
    </div>
    <div class="border border-neutral-300 dark:border-neutral-700 rounded-lg p-4 bg-neutral-50 dark:bg-neutral-900">
        <div class="flex items-center justify-between text-xs text-neutral-500 dark:text-neutral-400">
            <span>Selesai</span>
            <span class="font-bold text-emerald-500">#3</span>
        </div>
        <p class="text-xl font-bold text-neutral-800 dark:text-neutral-100 mt-1">{{ $selesai }}</p>
    </div>
    <div class="border border-neutral-300 dark:border-neutral-700 rounded-lg p-4 bg-neutral-50 dark:bg-neutral-900">
        <div class="flex items-center justify-between text-xs text-neutral-500 dark:text-neutral-400">
            <span>Diambil</span>
            <span class="font-bold text-violet-500">#4</span>
        </div>
        <p class="text-xl font-bold text-neutral-800 dark:text-neutral-100 mt-1">{{ $diambil }}</p>
    </div>
    <div class="border border-neutral-300 dark:border-neutral-700 rounded-lg p-4 bg-neutral-50 dark:bg-neutral-900">
        <div class="flex items-center justify-between text-xs text-neutral-500 dark:text-neutral-400">
            <span>Pendapatan</span>
            <span class="font-bold text-indigo-500">#5</span>
        </div>
        <p class="text-xl font-bold text-neutral-800 dark:text-neutral-100 mt-1">Rp {{ number_format($pendapatan, 0, ',', '.') }}</p>
    </div>
</div>

<!-- Grafik Status Pesanan & Pendapatan -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-7">
    <div class="border border-neutral-300 dark:border-neutral-700 rounded-lg p-4 bg-white dark:bg-neutral-900">
        <h2 class="text-sm font-bold text-neutral-800 dark:text-neutral-100 mb-3">Grafik Status Pesanan</h2>
        <div class="h-56">
            <canvas id="grafikStatus"></canvas>
        </div>
    </div>

    <div class="border border-neutral-300 dark:border-neutral-700 rounded-lg p-4 bg-white dark:bg-neutral-900">
        <h2 class="text-sm font-bold text-neutral-800 dark:text-neutral-100 mb-3">Grafik Pendapatan</h2>
        <div class="h-56">
            <canvas id="grafikPendapatan"></canvas>
        </div>
    </div>
</div>

<!-- 5 Pesanan Terakhir (Tabel Bernomor 1 - 5) -->
<h2 class="text-base font-bold text-neutral-800 dark:text-neutral-100 mb-3">5 Pesanan Terakhir</h2>
<div class="border border-neutral-300 dark:border-neutral-700 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead class="bg-neutral-200 dark:bg-neutral-800 border-b border-neutral-300 dark:border-neutral-700">
            <tr>
                <th class="p-3 w-14 text-center">No</th>
                <th class="p-3">Kode</th>
                <th class="p-3">Pelanggan</th>
                <th class="p-3">Status</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200 dark:divide-neutral-800">
            @forelse($pesananTerbaru as $index => $p)
            <tr>
                <td class="p-3 text-center font-semibold text-neutral-700 dark:text-neutral-300">{{ $index + 1 }}</td>
                <td class="p-3 font-medium">{{ $p->kode_pesanan }}</td>
                <td class="p-3">{{ $p->user->nama ?? '-' }}</td>
                <td class="p-3 capitalize">{{ $p->status }}</td>
                <td class="p-3">
                    <a href="{{ route('kasir.index', ['id_pesanan' => $p->id_pesanan]) }}"
                       class="px-2.5 py-1 bg-neutral-200 hover:bg-neutral-300 border border-neutral-300 text-neutral-900 text-xs font-semibold rounded">
                        Timbang / Kasir
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-4 text-center text-neutral-500">Belum ada pesanan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let chartStatusInstance = null;
let chartPendapatanInstance = null;

function renderDashboardCharts() {
    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#e5e5e5' : '#374151';
    const gridColor = isDark ? 'rgba(255, 255, 255, 0.14)' : 'rgba(0, 0, 0, 0.08)';

    const barBgColors = isDark
        ? ['rgba(251, 191, 36, 0.85)', 'rgba(56, 189, 248, 0.85)', 'rgba(52, 211, 153, 0.85)', 'rgba(167, 139, 250, 0.85)']
        : ['rgba(245, 158, 11, 0.85)', 'rgba(14, 165, 233, 0.85)', 'rgba(16, 185, 129, 0.85)', 'rgba(139, 92, 246, 0.85)'];

    const barBorderColors = isDark
        ? ['#fbbf24', '#38bdf8', '#34d399', '#a78bfa']
        : ['#d97706', '#0284c7', '#059669', '#7c3aed'];

    const lineStrokeColor = isDark ? '#38bdf8' : '#0284c7';
    const lineFillColor = isDark ? 'rgba(56, 189, 248, 0.22)' : 'rgba(2, 132, 199, 0.16)';
    const pointBgColor = isDark ? '#34d399' : '#10b981';

    const ctxStatus = document.getElementById('grafikStatus').getContext('2d');
    if (chartStatusInstance) chartStatusInstance.destroy();
    chartStatusInstance = new Chart(ctxStatus, {
        type: 'bar',
        data: {
            labels: ['1. Menunggu', '2. Diproses', '3. Selesai', '4. Diambil'],
            datasets: [{
                label: 'Jumlah Pesanan',
                data: [{{ $menunggu }}, {{ $diproses }}, {{ $selesai }}, {{ $diambil }}],
                backgroundColor: barBgColors,
                borderColor: barBorderColors,
                borderWidth: 1.5,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: {
                    ticks: { color: textColor, font: { weight: '600' } },
                    grid: { color: gridColor }
                },
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, color: textColor },
                    grid: { color: gridColor }
                }
            }
        }
    });

    const ctxBayar = document.getElementById('grafikPendapatan').getContext('2d');
    if (chartPendapatanInstance) chartPendapatanInstance.destroy();
    chartPendapatanInstance = new Chart(ctxBayar, {
        type: 'line',
        data: {
            labels: @json($chartTanggal),
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: @json($chartPendapatan),
                borderColor: lineStrokeColor,
                backgroundColor: lineFillColor,
                fill: true,
                tension: 0.35,
                borderWidth: 2.5,
                pointRadius: 5,
                pointBackgroundColor: pointBgColor,
                pointBorderColor: '#ffffff',
                pointBorderWidth: 1.5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: {
                    ticks: { color: textColor, font: { weight: '600' } },
                    grid: { color: gridColor }
                },
                y: {
                    beginAtZero: true,
                    ticks: { color: textColor },
                    grid: { color: gridColor }
                }
            }
        }
    });
}

document.addEventListener('DOMContentLoaded', renderDashboardCharts);
window.addEventListener('trias:theme-changed', renderDashboardCharts);
</script>
@endsection

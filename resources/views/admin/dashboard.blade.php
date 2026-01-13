@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-description', 'Overview dan statistik sistem')

@section('content')
    {{-- 1. WELCOME BANNER --}}
    <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-3xl shadow-2xl mb-8 p-8">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute -top-10 -right-10 w-72 h-72 bg-white rounded-full blur-3xl"></div>
            <div class="absolute -bottom-10 -left-10 w-72 h-72 bg-white rounded-full blur-3xl"></div>
        </div>
        <div class="relative z-10 text-white">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h1>
                    <p class="text-indigo-100 text-lg">Kelola sistem dokumentasi dengan mudah dan efisien</p>
                </div>
                <div class="flex items-center gap-3 bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl px-6 py-4">
                    <i class="fas fa-calendar-alt text-2xl"></i>
                    <div>
                        <p class="text-sm opacity-80">Hari ini</p>
                        <p class="font-semibold text-lg">{{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. QUICK STATS SUMMARY --}}
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-gray-100">
        <div class="flex items-center mb-4">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-chart-line text-indigo-600 mr-2"></i> Ringkasan Statistik
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Total Master Data --}}
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4 border border-blue-200">
                <p class="text-blue-600 text-sm font-semibold mb-1">Total Data Master</p>
                <p class="text-3xl font-bold text-blue-700">
                    {{ $data['unitkerja']['total'] + $data['namakegiatan']['total'] + $data['jenisdokumen']['total'] }}
                </p>
            </div>
            {{-- Total Dokumentasi --}}
            <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-xl p-4 border border-emerald-200">
                <p class="text-emerald-600 text-sm font-semibold mb-1">Total Dokumentasi</p>
                <p class="text-3xl font-bold text-emerald-700">{{ $data['dokumentasi']['total'] }}</p>
            </div>
            {{-- Total Users --}}
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-4 border border-purple-200">
                <p class="text-purple-600 text-sm font-semibold mb-1">Pengguna Aktif</p>
                <p class="text-3xl font-bold text-purple-700">{{ $data['users']['total'] }}</p>
            </div>
        </div>
    </div>

    {{-- 3. MAIN ACTIONABLE CARDS (Navigasi Utama) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6 mb-8">
        @php
            $cards = [
                ['route' => 'admin.unit_kerja', 'color' => 'from-blue-500 to-blue-700', 'hover' => 'from-blue-400 to-cyan-400', 'icon' => 'fa-project-diagram', 'data' => $data['unitkerja'], 'desc' => 'Total unit kerja'],
                ['route' => 'admin.nama_kegiatan', 'color' => 'from-emerald-500 to-teal-700', 'hover' => 'from-emerald-400 to-green-400', 'icon' => 'fa-tag', 'data' => $data['namakegiatan'], 'desc' => 'Jumlah kegiatan'],
                ['route' => 'admin.jenis_dokumen', 'color' => 'from-orange-500 to-red-600', 'hover' => 'from-orange-400 to-pink-400', 'icon' => 'fa-file-alt', 'data' => $data['jenisdokumen'], 'desc' => 'Total jenis dokumen'],
                ['route' => 'admin.dokumentasi', 'color' => 'from-purple-500 to-indigo-700', 'hover' => 'from-purple-400 to-blue-400', 'icon' => 'fa-folder-open', 'data' => $data['dokumentasi'], 'desc' => 'Dokumentasi kegiatan'],
                ['route' => 'admin.users', 'color' => 'from-cyan-500 to-blue-600', 'hover' => 'from-cyan-400 to-teal-400', 'icon' => 'fa-users', 'data' => $data['users'], 'desc' => 'Jumlah pengguna'],
            ];
        @endphp

        @foreach($cards as $card)
        <a href="{{ route($card['route']) }}" class="block group">
            <div class="relative overflow-hidden bg-gradient-to-br {{ $card['color'] }} rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                <div class="absolute inset-0 bg-gradient-to-r {{ $card['hover'] }} opacity-0 group-hover:opacity-20 transition-opacity"></div>
                <div class="relative p-6 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-white bg-opacity-20 backdrop-blur-sm rounded-xl flex items-center justify-center group-hover:rotate-12 transition-transform">
                            <i class="fas {{ $card['icon'] }} text-xl"></i>
                        </div>
                        <i class="fas {{ $card['icon'] }} text-4xl opacity-10"></i>
                    </div>
                    <h3 class="text-sm font-semibold opacity-80">{{ $card['data']['label'] }}</h3>
                    <p class="text-4xl font-bold my-1">{{ $card['data']['total'] }}</p>
                    <div class="flex items-center justify-between mt-4">
                        <p class="text-xs opacity-70">{{ $card['desc'] }}</p>
                        <i class="fas fa-arrow-right text-xs group-hover:translate-x-2 transition-transform"></i>
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    {{-- 4. CHARTS SECTION --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Bar Chart --}}
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-chart-bar text-blue-600 mr-2"></i> Dokumentasi per Nama Kegiatan
            </h2>
            <div class="relative h-72">
                <canvas id="dokumentasiPerKegiatanChart"></canvas>
            </div>
        </div>

        {{-- Pie Chart --}}
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-chart-pie text-purple-600 mr-2"></i> Distribusi Jenis Dokumen
            </h2>
            <div class="relative h-72">
                <canvas id="jenisDokumenChart"></canvas>
            </div>
        </div>
    </div>

    {{-- 5. ACTIVITY TREND & QUICK STATS --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        {{-- Line Chart --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-gray-800">
                    <i class="fas fa-chart-line text-emerald-600 mr-2"></i> Trend Dokumentasi (6 Bulan Terakhir)
                </h2>
                <span class="text-xs text-gray-400 italic font-medium">Update: {{ now()->format('d M Y') }}</span>
            </div>
            <div class="relative h-80">
                <canvas id="trendDokumentasiChart"></canvas>
            </div>
        </div>

        {{-- Quick Activity Info --}}
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl shadow-lg p-6 text-white">
            <h2 class="text-xl font-bold mb-6 flex items-center">
                <i class="fas fa-bolt text-yellow-400 mr-2"></i> Aktivitas Terkini
            </h2>
            <div class="space-y-4">
                @php
                    $indicators = [
                        ['label' => 'Hari Ini', 'key' => 'today', 'icon' => 'fa-calendar-day', 'bg' => 'bg-blue-500'],
                        ['label' => 'Minggu Ini', 'key' => 'week', 'icon' => 'fa-calendar-week', 'bg' => 'bg-indigo-500'],
                        ['label' => 'Bulan Ini', 'key' => 'month', 'icon' => 'fa-calendar-alt', 'bg' => 'bg-purple-500'],
                    ];
                @endphp
                @foreach($indicators as $ind)
                <div class="bg-white bg-opacity-10 backdrop-blur-md rounded-xl p-4 border border-white border-opacity-10 hover:bg-opacity-20 transition-all">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold uppercase tracking-wider opacity-60">{{ $ind['label'] }}</span>
                        <div class="w-8 h-8 {{ $ind['bg'] }} rounded-lg flex items-center justify-center">
                            <i class="fas {{ $ind['icon'] }} text-xs"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-bold">{{ $data['dokumentasi'][$ind['key']] ?? 0 }}</p>
                    <p class="text-[10px] opacity-50 mt-1 italic">*Data dokumentasi baru</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. DATA INITIALIZATION
        const chartData = @json($data['chartData'] ?? []);
        const colors = [
            'rgba(59, 130, 246, 0.8)', // blue
            'rgba(139, 92, 246, 0.8)', // purple
            'rgba(16, 185, 129, 0.8)', // emerald
            'rgba(249, 115, 22, 0.8)', // orange
            'rgba(236, 72, 153, 0.8)'  // pink
        ];

        // 2. CHART CONFIGURATIONS
        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                x: { grid: { display: false } }
            }
        };

        // --- BAR CHART ---
        if (chartData.dokumentasiPerKegiatan) {
            new Chart(document.getElementById('dokumentasiPerKegiatanChart'), {
                type: 'bar',
                data: {
                    labels: chartData.dokumentasiPerKegiatan.labels,
                    datasets: [{
                        data: chartData.dokumentasiPerKegiatan.data,
                        backgroundColor: colors,
                        borderRadius: 6
                    }]
                },
                options: commonOptions
            });
        }

        // --- PIE/DOUGHNUT CHART ---
        if (chartData.jenisDokumen) {
            new Chart(document.getElementById('jenisDokumenChart'), {
                type: 'doughnut',
                data: {
                    labels: chartData.jenisDokumen.labels,
                    datasets: [{
                        data: chartData.jenisDokumen.data,
                        backgroundColor: colors,
                        cutout: '65%'
                    }]
                },
                options: {
                    ...commonOptions,
                    plugins: { 
                        legend: { display: true, position: 'bottom', labels: { usePointStyle: true, padding: 20 } } 
                    },
                    scales: { y: { display: false }, x: { display: false } }
                }
            });
        }

        // --- LINE CHART ---
        if (chartData.trendDokumentasi) {
            new Chart(document.getElementById('trendDokumentasiChart'), {
                type: 'line',
                data: {
                    labels: chartData.trendDokumentasi.labels,
                    datasets: [{
                        data: chartData.trendDokumentasi.data,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4
                    }]
                },
                options: {
                    ...commonOptions,
                    interaction: { intersect: false, mode: 'index' }
                }
            });
        }
    });
</script>
@endpush
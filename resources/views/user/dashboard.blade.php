@extends('layouts.user')

@section('title', 'Dashboard User')

@section('page-title', 'Dashboard User')
@section('page-description', 'Selamat datang di dashboard dokumentasi kegiatan statistik')

@section('content')
<div>
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Dokumentasi -->
        <div class="dashboard-card rounded-xl p-6 text-white transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90 mb-1">Total Dokumentasi</p>
                    <h3 class="text-3xl font-bold">{{ $totalDokumentasi }}</h3>
                </div>
                <div class="w-14 h-14 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-file-alt text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 text-xs opacity-80">
                <i class="fas fa-chart-line mr-1"></i> Semua waktu
            </div>
        </div>

        <!-- Dokumentasi Bulan Ini -->
        <div class="bg-gradient-to-br from-green-400 to-cyan-500 rounded-xl p-6 text-white shadow-lg transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90 mb-1">Bulan Ini</p>
                    <h3 class="text-3xl font-bold">{{ $dokumentasiThisMonth }}</h3>
                </div>
                <div class="w-14 h-14 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-calendar-check text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 text-xs opacity-80">
                <i class="fas fa-clock mr-1"></i> {{ now()->format('F Y') }}
            </div>
        </div>

        <!-- Dokumentasi Tahun Ini -->
        <div class="bg-gradient-to-br from-orange-400 to-pink-500 rounded-xl p-6 text-white shadow-lg transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90 mb-1">Tahun Ini</p>
                    <h3 class="text-3xl font-bold">{{ $dokumentasiThisYear }}</h3>
                </div>
                <div class="w-14 h-14 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 text-xs opacity-80">
                <i class="fas fa-chart-pie mr-1"></i> Tahun {{ now()->year }}
            </div>
        </div>

        <!-- Rata-rata per Bulan -->
        <div class="bg-gradient-to-br from-indigo-400 to-purple-600 rounded-xl p-6 text-white shadow-lg transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90 mb-1">Rata-rata/Bulan</p>
                    <h3 class="text-3xl font-bold">{{ $dokumentasiThisYear > 0 ? round($dokumentasiThisYear / now()->month, 1) : 0 }}</h3>
                </div>
                <div class="w-14 h-14 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-chart-bar text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 text-xs opacity-80">
                <i class="fas fa-calculator mr-1"></i> Perhitungan otomatis
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Chart: Dokumentasi per Bulan -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-800 flex items-center">
                    <i class="fas fa-chart-line text-blue-500 mr-2"></i>
                    Dokumentasi per Bulan
                </h3>
                <span class="text-xs text-gray-500">12 bulan terakhir</span>
            </div>
            <canvas id="chartByMonth" class="w-full" height="250"></canvas>
        </div>

        <!-- Chart: Dokumentasi per Jenis -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-800 flex items-center">
                    <i class="fas fa-chart-pie text-purple-500 mr-2"></i>
                    Dokumentasi per Jenis
                </h3>
                <span class="text-xs text-gray-500">Total: {{ $totalDokumentasi }}</span>
            </div>
            <canvas id="chartByJenis" class="w-full" height="250"></canvas>
        </div>
    </div>
    
    <!-- Recent Documents Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-blue-500 to-purple-600">
            <h3 class="text-lg font-bold text-white flex items-center">
                <i class="fas fa-clock mr-2"></i>
                Dokumentasi Terbaru
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Judul Dokumentasi</th>
                        <th class="px-4 py-3 text-left">Unit Kerja</th>
                        <th class="px-4 py-3 text-left">Kegiatan</th>
                        <th class="px-4 py-3 text-left">Jenis</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentDocuments as $doc)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-gray-700">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-gray-900">{{ Str::limit($doc->judul_kegiatan, 40) }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">
                                    {{ $doc->unitKerja->nama ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ Str::limit($doc->namaKegiatan->nama ?? '-', 30) }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs">
                                    {{ $doc->jenisDokumen->nama ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-500 text-xs">
                                {{ $doc->created_at->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                                <i class="fas fa-inbox text-4xl mb-2"></i>
                                <p>Belum ada dokumentasi</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($recentDocuments->count() > 0)
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                <a href="{{ route('user.dokumentasi') }}" 
                   class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center justify-center">
                    Lihat Semua Dokumentasi
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        @endif
    </div>

    <!-- Chart.js Scripts -->
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Chart colors
            const colors = {
                primary: ['#667eea', '#764ba2', '#f093fb', '#f5576c', '#4facfe', '#00f2fe'],
                success: ['#43e97b', '#38f9d7'],
                warning: ['#fa709a', '#fee140'],
                info: ['#30cfd0', '#330867']
            };

            // 1. Chart per Bulan (Line Chart)
            const ctxMonth = document.getElementById('chartByMonth');
            if (ctxMonth) {
                const monthData = @json($chartDataByMonth);
                new Chart(ctxMonth, {
                    type: 'line',
                    data: {
                        labels: monthData.map(d => d.label),
                        datasets: [{
                            label: 'Jumlah Dokumentasi',
                            data: monthData.map(d => d.value),
                            borderColor: '#667eea',
                            backgroundColor: 'rgba(102, 126, 234, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#667eea',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 5,
                            pointHoverRadius: 7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'bottom'
                            },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                padding: 12,
                                titleColor: '#fff',
                                bodyColor: '#fff',
                                borderColor: '#667eea',
                                borderWidth: 1
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                },
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            // 2. Chart per Jenis (Doughnut Chart)
            const ctxJenis = document.getElementById('chartByJenis');
            if (ctxJenis) {
                const jenisData = @json($chartDataByJenis);
                new Chart(ctxJenis, {
                    type: 'doughnut',
                    data: {
                        labels: jenisData.map(d => d.label),
                        datasets: [{
                            data: jenisData.map(d => d.value),
                            backgroundColor: colors.primary,
                            borderWidth: 2,
                            borderColor: '#fff',
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    padding: 15,
                                    font: {
                                        size: 12
                                    },
                                    generateLabels: function(chart) {
                                        const data = chart.data;
                                        if (data.labels.length && data.datasets.length) {
                                            return data.labels.map((label, i) => {
                                                const value = data.datasets[0].data[i];
                                                return {
                                                    text: `${label}: ${value}`,
                                                    fillStyle: data.datasets[0].backgroundColor[i],
                                                    hidden: false,
                                                    index: i
                                                };
                                            });
                                        }
                                        return [];
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                padding: 12,
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = ((value / total) * 100).toFixed(1);
                                        return `${label}: ${value} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // 3. Chart per Unit Kerja (Bar Chart)
            const ctxUnit = document.getElementById('chartByUnit');
            if (ctxUnit) {
                const unitData = @json($chartDataByUnit);
                new Chart(ctxUnit, {
                    type: 'bar',
                    data: {
                        labels: unitData.map(d => d.label),
                        datasets: [{
                            label: 'Jumlah Dokumentasi',
                            data: unitData.map(d => d.value),
                            backgroundColor: [
                                'rgba(102, 126, 234, 0.8)',
                                'rgba(118, 75, 162, 0.8)',
                                'rgba(67, 233, 123, 0.8)',
                                'rgba(245, 87, 108, 0.8)',
                                'rgba(79, 172, 254, 0.8)',
                                'rgba(0, 242, 254, 0.8)'
                            ],
                            borderColor: [
                                '#667eea',
                                '#764ba2',
                                '#43e97b',
                                '#f5576c',
                                '#4facfe',
                                '#00f2fe'
                            ],
                            borderWidth: 2,
                            borderRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                padding: 12
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                },
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
    @endpush
</div>
@endsection

@push('styles')
<style>
    /* Additional dashboard styles */
    .dashboard-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
    }
    
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
    }

    /* Smooth animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fadeInUp {
        animation: fadeInUp 0.5s ease-out;
    }

    /* Chart container responsive */
    canvas {
        max-height: 300px;
    }

    @media (max-width: 768px) {
        canvas {
            max-height: 250px;
        }
    }
</style>
@endpush
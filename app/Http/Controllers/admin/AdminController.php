<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitKerja;
use App\Models\NamaKegiatan;
use App\Models\JenisDokumen;
use App\Models\Dokumentasi;
use App\Models\User;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        /**
         * =========================
         * DATA STATISTIK UTAMA
         * =========================
         */
        $data = [
            'unitkerja' => [
                'label' => 'Unit Kerja',
                'total' => UnitKerja::count(),
            ],

            'namakegiatan' => [
                'label' => 'Nama Kegiatan',
                'total' => NamaKegiatan::count(),
            ],

            'jenisdokumen' => [
                'label' => 'Jenis Dokumen',
                'total' => JenisDokumen::count(),
            ],

            'dokumentasi' => [
                'label' => 'Dokumentasi Kegiatan',
                'total' => Dokumentasi::count(),
                'today' => Dokumentasi::whereDate('created_at', Carbon::today())->count(),
                'week'  => Dokumentasi::whereBetween('created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek(),
                ])->count(),
                'month' => Dokumentasi::whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year)
                    ->count(),
            ],

            'users' => [
                'label' => 'Daftar Pengguna',
                'total' => User::count(),
            ],
        ];

        /**
         * =========================
         * DATA UNTUK GRAFIK
         * =========================
         */
        $data['chartData'] = [
            'dokumentasiPerKegiatan' => $this->getDokumentasiPerKegiatan(),
            'jenisDokumen'           => $this->getDistribusiJenisDokumen(),
            'trendDokumentasi'       => $this->getTrendDokumentasi(),
        ];

        /**
         * =========================
         * TOP & RECENT DATA
         * =========================
         */
        $data['topKegiatan'] = NamaKegiatan::withCount('dokumentasi')
            ->orderByDesc('dokumentasi_count')
            ->limit(5)
            ->get();

        $data['recentDokumentasi'] = Dokumentasi::with(['unitKerja', 'namaKegiatan'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('data'));
    }

    /**
     * =====================================
     * Dokumentasi per Nama Kegiatan
     * =====================================
     */
    private function getDokumentasiPerKegiatan(): array
    {
        $kegiatan = NamaKegiatan::withCount('dokumentasi')
            ->orderByDesc('dokumentasi_count')
            ->limit(10)
            ->get();

        return [
            'labels' => $kegiatan->pluck('nama')->toArray(),
            'data'   => $kegiatan->pluck('dokumentasi_count')->toArray(),
        ];
    }

    /**
     * =====================================
     * Distribusi Jenis Dokumen
     * =====================================
     */
    private function getDistribusiJenisDokumen(): array
    {
        $jenisDokumen = JenisDokumen::withCount('dokumentasi')
            ->having('dokumentasi_count', '>', 0)
            ->orderByDesc('dokumentasi_count')
            ->get();

        return [
            'labels' => $jenisDokumen->pluck('nama')->toArray(),
            'data'   => $jenisDokumen->pluck('dokumentasi_count')->toArray(),
        ];
    }

    /**
     * =====================================
     * Trend Dokumentasi 6 Bulan Terakhir
     * =====================================
     */
    private function getTrendDokumentasi(): array
    {
        $labels = [];
        $data   = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);

            $labels[] = $date->locale('id')->format('M Y');
            $data[] = Dokumentasi::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        return [
            'labels' => $labels,
            'data'   => $data,
        ];
    }
}

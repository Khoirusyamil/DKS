<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Dokumentasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // Total dokumentasi user
        $totalDokumentasi = Dokumentasi::where('user_id', $userId)->count();

        // Dokumentasi bulan ini
        $dokumentasiThisMonth = Dokumentasi::where('user_id', $userId)
            ->whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->count();

        // Dokumentasi tahun ini
        $dokumentasiThisYear = Dokumentasi::where('user_id', $userId)
            ->whereYear('created_at', $currentYear)
            ->count();

        // Dokumen terbaru (5 terakhir)
        $recentDocuments = Dokumentasi::with(['unitKerja', 'namaKegiatan', 'jenisDokumen'])
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        // Data chart per bulan (12 bulan terakhir)
        $chartDataByMonth = Dokumentasi::where('user_id', $userId)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                return [
                    'label' => date('M Y', mktime(0, 0, 0, $item->month, 1, $item->year)),
                    'value' => $item->total
                ];
            });

        // Data chart per jenis dokumen
        $chartDataByJenis = Dokumentasi::with('jenisDokumen')
            ->where('user_id', $userId)
            ->select('jenis_dokumen_id', DB::raw('COUNT(*) as total'))
            ->groupBy('jenis_dokumen_id')
            ->get()
            ->map(function ($item) {
                return [
                    'label' => $item->jenisDokumen->nama ?? 'Tidak Ada',
                    'value' => $item->total
                ];
            });

        // Data chart per unit kerja
        $chartDataByUnit = Dokumentasi::with('unitKerja')
            ->where('user_id', $userId)
            ->select('unit_kerja_id', DB::raw('COUNT(*) as total'))
            ->groupBy('unit_kerja_id')
            ->get()
            ->map(function ($item) {
                return [
                    'label' => $item->unitKerja->nama ?? 'Tidak Ada',
                    'value' => $item->total
                ];
            });

        // Top 5 kegiatan dengan dokumentasi terbanyak
        $topKegiatan = Dokumentasi::with('namaKegiatan')
            ->where('user_id', $userId)
            ->select('nama_kegiatan_id', DB::raw('COUNT(*) as total'))
            ->groupBy('nama_kegiatan_id')
            ->orderByDesc('total')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'nama' => $item->namaKegiatan->nama ?? 'Tidak Ada',
                    'total' => $item->total
                ];
            });

        return view('user.dashboard', compact(
            'totalDokumentasi',
            'dokumentasiThisMonth',
            'dokumentasiThisYear',
            'recentDocuments',
            'chartDataByMonth',
            'chartDataByJenis',
            'chartDataByUnit',
            'topKegiatan'
        ));
    }
}
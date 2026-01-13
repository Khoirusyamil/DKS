<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\JenisDokumen;
use App\Models\UnitKerja;
use App\Models\NamaKegiatan;
use App\Services\DashboardStatService;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            // =========================
            // DATA EXISTING
            // =========================
            'jenisDokumen' => JenisDokumen::all(),
            'unitKerja'    => UnitKerja::all(),
            'namaKegiatan' => NamaKegiatan::all(),

            // =========================
            // DATA STATISTIK (ADMIN)
            // =========================
            'stats' => DashboardStatService::publicStats(),
        ]);
    }
}

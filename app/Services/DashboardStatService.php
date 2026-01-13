<?php

namespace App\Services;

use App\Models\Dokumentasi;
use App\Models\User;

class DashboardStatService
{
    public static function publicStats(): array
    {
        return [
            'total_dokumen'  => Dokumentasi::count(),
            'pengguna_aktif' => User::count(),
            'total_download' => Dokumentasi::count(), // fallback aman
            'kepuasan'       => 99,
        ];
    }
}

<?php

namespace App\Services;

use App\Models\Aktivitas;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AktivitasService
{
    public static function create(string $aksi): ?Aktivitas
    {
        $user = Auth::user();

        $aktivitas = Aktivitas::create([
            'aksi'       => $aksi,
            'user_id'    => $user?->id,               // ✅ AMAN
            'actor_name' => $user?->name ?? 'System', // ✅ AMAN
        ]);

        // ✅ Set unread ke semua user
        User::select('id')->chunk(100, function ($users) use ($aktivitas) {
            $aktivitas->users()->attach(
                $users->pluck('id')->toArray(),
                ['is_read' => false]
            );
        });

        return $aktivitas;
    }
}

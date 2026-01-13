<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AktivitasTerbaru extends Component
{
    /**
     * Menentukan apakah dropdown notifikasi terbuka
     */
    public bool $showDropdown = false;

    /**
     * Ambil 10 aktivitas terbaru milik user login
     */
    public function getAktivitasProperty()
    {
        return Auth::user()
            ->aktivitas()
            ->latest('aktivitas.created_at')
            ->limit(10)
            ->get();
    }

    /**
     * Hitung jumlah aktivitas yang belum dibaca (PER USER)
     */
    public function getUnreadCountProperty()
    {
        return DB::table('aktivitas_user')
            ->where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();
    }

    /**
     * Toggle dropdown notifikasi
     * Saat dibuka → tandai semua aktivitas sebagai read
     */
    public function toggleDropdown()
    {
        $this->showDropdown = ! $this->showDropdown;

        if ($this->showDropdown) {
            $this->markAllAsRead();
        }
    }

    /**
     * Tandai satu aktivitas sebagai sudah dibaca
     */
    public function markAsRead(int $aktivitasId)
    {
        DB::table('aktivitas_user')
            ->where('user_id', Auth::id())
            ->where('aktivitas_id', $aktivitasId)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    /**
     * Tandai SEMUA aktivitas user login sebagai sudah dibaca
     */
    public function markAllAsRead()
    {
        DB::table('aktivitas_user')
            ->where('user_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    /**
     * Render komponen
     */
    public function render()
    {
        return view('livewire.aktivitas-terbaru');
    }
}

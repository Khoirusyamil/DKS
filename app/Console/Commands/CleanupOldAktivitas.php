<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Aktivitas;

class CleanupOldAktivitas extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'cleanup:aktivitas';

    /**
     * The console command description.
     */
    protected $description = 'Menghapus aktivitas lama dan menyisakan 15 aktivitas terbaru';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $ids = Aktivitas::orderByDesc('created_at')
            ->skip(15)
            ->pluck('id');

        $deleted = Aktivitas::whereIn('id', $ids)->delete();

        $this->info("Berhasil menghapus {$deleted} aktivitas lama.");

        return Command::SUCCESS;
    }
}

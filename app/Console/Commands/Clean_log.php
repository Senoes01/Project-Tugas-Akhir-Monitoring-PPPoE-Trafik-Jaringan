<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Clean_log extends Command
{
    /**
     * Nama command artisan
     */
    protected $signature = 'logs:clear-old';

    /**
     * Deskripsi command
     */
    protected $description = 'Hapus log yang lebih dari 1 hari dari tabel semua_log';

    /**
     * Jalankan command
     */
    public function handle()
    {
        $limit = Carbon::now()->today();

        $deleted = DB::table('semua_log')
            ->where('created_at', '<', $limit)
            ->delete();

        $this->info("$deleted log berhasil dihapus.");
    }
}

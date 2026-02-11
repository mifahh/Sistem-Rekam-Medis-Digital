<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Session;

class FlushAllSessions extends Command
{
    protected $signature = 'session:flush';
    protected $description = 'Hapus semua session untuk semua user';

    public function handle()
    {
        Session::flush();
        $this->info('Semua session berhasil dihapus.');
    }
}

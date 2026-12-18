<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('cbt:sync-kondisi', function () {
    $devices = \App\Models\Perangkat::whereHas('pemeliharaan')->get();
    foreach ($devices as $perangkat) {
        $perangkat->recalculateKondisiFromLogs();
    }
    foreach (\App\Models\Ruangan::all() as $ruangan) {
        if ($ruangan->keterangan && str_contains($ruangan->keterangan, 'Layout Pola B: ')) {
            $ruangan->update(['keterangan' => str_replace('Layout Pola B: ', 'Terdiri dari ', $ruangan->keterangan)]);
        }
    }
    $this->info("Synced kondisi for {$devices->count()} perangkat.");
})->purpose('Sinkronisasi kondisi perangkat berdasarkan log pemeliharaan aktif');

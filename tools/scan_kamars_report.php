<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Scan for missing gambar
$kamars = DB::table('kamars')
    ->select('id', 'no_kamar', 'tipe_kamar', 'gambar')
    ->get();

foreach ($kamars as $kamar) {
    $gambarExists = $kamar->gambar && Storage::disk('public')->exists($kamar->gambar);
    echo "Kamar ID: {$kamar->id}\n";
    echo "No Kamar: {$kamar->no_kamar}\n";
    echo "Tipe Kamar: {$kamar->tipe_kamar}\n";
    echo "Gambar: " . ($gambarExists ? 'Ada' : 'Tidak Ada') . "\n";
    echo "-----------------------------\n";
}

echo "Selesai memindai kamar.\n";

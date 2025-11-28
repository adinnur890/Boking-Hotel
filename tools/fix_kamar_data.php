<?php
// Jalankan: php tools/fix_kamar_data.php
require __DIR__ . '/../vendor/autoload.php';

use App\Models\Kamar;

// Bootstrap Laravel
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Perbaiki semua kamar yang tipe_kamar kosong/null
$kamars = Kamar::whereNull('tipe_kamar')->orWhere('tipe_kamar', '')->get();
foreach ($kamars as $kamar) {
    $kamar->tipe_kamar = 'Deluxe';
    $kamar->save();
}

// Perbaiki semua kamar yang status kosong/null/bukan 'tersedia'
$kamars = Kamar::whereNull('status')->orWhere('status', '!=', 'tersedia')->get();
foreach ($kamars as $kamar) {
    $kamar->status = 'tersedia';
    $kamar->save();
}

echo "Semua kamar sudah diperbaiki: kolom tipe_kamar dan status diisi dengan benar.\n";

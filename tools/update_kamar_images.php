<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Update kamar images
$kamars = DB::table('kamars')->get();

foreach ($kamars as $kamar) {
    $defaultImage = 'hotels/kamar_' . $kamar->id . '.jpg';
    if (!Storage::disk('public')->exists($defaultImage)) {
        echo "Skipping Kamar ID: {$kamar->id}, image not found\n";
        continue;
    }

    DB::table('kamars')->where('id', $kamar->id)->update(['gambar' => $defaultImage]);
    echo "Updated Kamar ID: {$kamar->id} with image: {$defaultImage}\n";
}

echo "Selesai memperbarui gambar kamar.\n";

<?php

use App\Models\Kamar;

require __DIR__ . '/../bootstrap/app.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class);
require __DIR__ . '/../vendor/autoload.php';

// Fix missing images for rooms
Kamar::whereNull('gambar')->get()->each(function ($kamar) {
    $kamar->gambar = 'hotels/kamar_' . $kamar->id . '.jpg';
    $kamar->save();
});

echo "Missing images fixed successfully.";

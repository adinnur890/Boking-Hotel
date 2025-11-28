<?php
// tools/apply_kamar_hotel_images.php
// Sets kamar->gambar to files in storage/app/public/hotels/kamar_{id}.jpg if present

require __DIR__ . "/../vendor/autoload.php";
$app = require __DIR__ . "/../bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use App\Models\Kamar;

$kamars = Kamar::all();
foreach ($kamars as $kamar) {
    $path = "hotels/kamar_{$kamar->id}.jpg";
    $full = storage_path("app/public/{$path}");
    if (file_exists($full) && filesize($full) > 0) {
        $kamar->gambar = $path;
        $kamar->save();
        echo "Updated kamar id={$kamar->id} -> {$path}\n";
    } else {
        echo "No file for kamar id={$kamar->id} at {$full}\n";
    }
}

echo "Done.\n";

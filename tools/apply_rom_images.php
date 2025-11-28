<?php
// tools/apply_rom_images.php
// Copies images from public/storage/rom/ into storage/app/public/hotels/ and assigns them to kamars.gambar

require __DIR__ . "/../vendor/autoload.php";
$app = require __DIR__ . "/../bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use App\Models\Kamar;

echo "Scanning public/storage/rom for images...\n";
$romDir = public_path('storage/rom');
if (!is_dir($romDir)) {
    echo "Folder {$romDir} does not exist. Create it and put your images there (one image per kamar).\n";
}

$files = [];
if (is_dir($romDir)) {
    $all = scandir($romDir);
    foreach ($all as $f) {
        if (in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), ['jpg','jpeg','png','webp'])) {
            $files[] = $romDir . DIRECTORY_SEPARATOR . $f;
        }
    }
}

if (count($files) === 0) {
    echo "No images found in {$romDir}. Falling back to existing hotel images (hotels/kamar_{id}.jpg)\n";
}

$kamars = Kamar::all();
if ($kamars->count() === 0) {
    echo "No kamars found in DB. Exiting.\n";
    exit;
}

$storageDir = storage_path('app/public/hotels');
if (!is_dir($storageDir)) mkdir($storageDir, 0755, true);

$i = 0;
foreach ($kamars as $kamar) {
    $targetFilename = "kamar_{$kamar->id}.jpg";
    $targetPath = $storageDir . DIRECTORY_SEPARATOR . $targetFilename;

    if (isset($files[$i])) {
        // copy user's rom image into hotels folder
        if (!copy($files[$i], $targetPath)) {
            echo "Failed to copy {$files[$i]} -> {$targetPath}\n";
            $i++;
            continue;
        }
        echo "Copied {$files[$i]} -> {$targetPath}\n";
        $kamar->gambar = 'hotels/' . $targetFilename;
        $kamar->save();
        echo "Updated kamar id={$kamar->id} -> hotels/{$targetFilename}\n";
    } else {
        // no user image for this kamar: leave existing or fallback to already-downloaded curated
        if (file_exists($targetPath) && filesize($targetPath) > 0) {
            $kamar->gambar = 'hotels/' . $targetFilename;
            $kamar->save();
            echo "Kept existing image for kamar id={$kamar->id}\n";
        } else {
            echo "No image available for kamar id={$kamar->id} and no files provided.\n";
        }
    }
    $i++;
}

echo "Done. Run 'php artisan view:clear; php artisan cache:clear' and refresh browser.\n";

<?php
// tools/assign_unsplash_images.php
// Downloads curated Unsplash hotel images and assigns them to kamars.gambar

require __DIR__ . "/../vendor/autoload.php";

$app = require __DIR__ . "/../bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Storage;
use App\Models\Kamar;

// Curated search endpoints (random images matching keywords). These will redirect to real images.
$imageSources = [
    'https://source.unsplash.com/1600x900/?hotel,room',
    'https://source.unsplash.com/1600x900/?hotel,lobby',
    'https://source.unsplash.com/1600x900/?hotel,bed',
    'https://source.unsplash.com/1600x900/?resort,room',
    'https://source.unsplash.com/1600x900/?boutique,hotel',
    'https://source.unsplash.com/1600x900/?hotel,interior',
    'https://source.unsplash.com/1600x900/?hotel,exterior',
    'https://source.unsplash.com/1600x900/?luxury,hotel'
];

function downloadImage($url, $saveTo)
{
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $data = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    if ($data === false || $httpCode >= 400) {
        return false;
    }
    $dir = dirname($saveTo);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    file_put_contents($saveTo, $data);
    return true;
}

echo "Scanning kamars for missing gambar...\n";
$kamars = Kamar::whereNull('gambar')->orWhere('gambar', '')->get();
$count = $kamars->count();
echo "Found {$count} kamars missing gambar.\n";
if ($count === 0) {
    echo "No kamars need images. Exiting.\n";
    exit(0);
}

$storageDir = storage_path('app/public/hotels');
if (!is_dir($storageDir)) {
    mkdir($storageDir, 0755, true);
}

$i = 0;
foreach ($kamars as $kamar) {
    $source = $imageSources[$i % count($imageSources)];
    $filename = "kamar_{$kamar->id}.jpg";
    $savePath = $storageDir . DIRECTORY_SEPARATOR . $filename;

    echo "Downloading image for Kamar id={$kamar->id} from {$source} ... ";
    $ok = downloadImage($source, $savePath);
    if (!$ok) {
        echo "FAILED\n";
        $i++;
        continue;
    }

    // Save DB path relative to public disk
    $dbPath = 'hotels/' . $filename;
    $kamar->gambar = $dbPath;
    $kamar->save();

    echo "OK -> {$dbPath}\n";
    $i++;
}

// Create storage symlink if missing
if (!file_exists(public_path('storage'))) {
    echo "Creating storage symlink...\n";
    try {
        // Attempt to run artisan storage:link
        passthru(PHP_BINARY . ' ' . __DIR__ . '/../artisan storage:link', $ret);
        if ($ret === 0) {
            echo "storage:link created.\n";
        } else {
            echo "storage:link returned code {$ret}.\n";
        }
    } catch (Exception $e) {
        echo "Could not create symlink: {$e->getMessage()}\n";
    }
} else {
    echo "Storage symlink already exists.\n";
}

echo "Done. Please run 'php artisan view:clear; php artisan cache:clear' and hard-refresh your browser.\n";

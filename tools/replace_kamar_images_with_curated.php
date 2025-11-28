<?php
// tools/replace_kamar_images_with_curated.php
// Downloads curated hotel-like images (picsum seeded) and replaces kamars.gambar for all rooms.

require __DIR__ . "/../vendor/autoload.php";

$app = require __DIR__ . "/../bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Kamar;

function downloadImage($url, $saveTo)
{
    // Try PHP cURL first
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $data = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($data !== false && $httpCode < 400) {
            $dir = dirname($saveTo);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            file_put_contents($saveTo, $data);
            return true;
        }
    }

    // Fallback: use PowerShell's Invoke-WebRequest (Windows environment)
    $ps = "powershell -Command \"Invoke-WebRequest -Uri '{$url}' -OutFile '{$saveTo}' -UseBasicParsing\"";
    exec($ps, $output, $ret);
    if ($ret === 0 && file_exists($saveTo) && filesize($saveTo) > 0) {
        return true;
    }

    return false;
}

echo "Loading kamars...\n";
$kamars = Kamar::all();
$total = $kamars->count();
echo "Found {$total} kamars.\n";

if ($total === 0) {
    echo "No kamars found. Exiting.\n";
    exit(0);
}

$storageDir = storage_path('app/public/hotels');
if (!is_dir($storageDir)) {
    mkdir($storageDir, 0755, true);
}

$seeds = [
    'hotel-a','hotel-b','hotel-c','hotel-d','hotel-e','hotel-f','hotel-g','hotel-h','hotel-i','hotel-j','hotel-k','hotel-l'
];

$i = 0;
foreach ($kamars as $kamar) {
    $seed = $seeds[$i % count($seeds)];
    $source = "https://picsum.photos/seed/{$seed}/1600/900";
    $filename = "kamar_{$kamar->id}.jpg";
    $savePath = $storageDir . DIRECTORY_SEPARATOR . $filename;

    echo "Downloading for Kamar id={$kamar->id} (seed={$seed}) ... ";
    $ok = downloadImage($source, $savePath);
    if (!$ok) {
        echo "FAILED\n";
        $i++;
        continue;
    }

    $dbPath = 'hotels/' . $filename;
    $kamar->gambar = $dbPath;
    $kamar->save();

    echo "OK -> {$dbPath}\n";
    $i++;
}

echo "Replacement complete. Run 'php artisan view:clear; php artisan cache:clear' and hard-refresh your browser.\n";

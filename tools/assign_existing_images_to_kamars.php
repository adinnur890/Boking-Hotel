<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

echo "Assigning existing public storage images to kamars without gambar...\n";

$files = [];
// look into storage/app/public/bukti_pembayaran and storage/app/public/hotels
foreach (['bukti_pembayaran', 'hotels'] as $dir) {
    $diskPath = storage_path('app/public/' . $dir);
    if (is_dir($diskPath)) {
        $scanned = array_values(array_filter(scandir($diskPath), function($f) use ($diskPath) {
            return is_file($diskPath . '/' . $f) && preg_match('/\.(jpe?g|png|gif)$/i', $f);
        }));
        foreach ($scanned as $f) {
            $files[] = $dir . '/' . $f;
        }
    }
}

if (empty($files)) {
    echo "No candidate images found in public storage.\n";
    exit(1);
}

$kamars = DB::table('kamars')->whereNull('gambar')->orWhere('gambar', '')->get();
if ($kamars->isEmpty()) {
    echo "No kamars need images.\n";
    exit(0);
}

echo "Found " . count($kamars) . " kamars to update, " . count($files) . " images available.\n";

$i = 0;
foreach ($kamars as $k) {
    $file = $files[$i % count($files)];
    DB::table('kamars')->where('id', $k->id)->update(['gambar' => $file, 'updated_at' => now()]);
    echo "- Kamar id={$k->id} => {$file}\n";
    $i++;
}

echo "Done. Reload your browser to see changes.\n";
exit(0);

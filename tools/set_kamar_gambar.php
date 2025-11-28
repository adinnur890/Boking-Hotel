<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$id = $argv[1] ?? null;
$file = $argv[2] ?? null;

if (!$id || !$file) {
    echo "Usage: php tools/set_kamar_gambar.php <kamar_id> <relative_path_in_public_disk>\n";
    exit(1);
}

$affected = DB::table('kamars')->where('id', $id)->update(['gambar' => $file, 'updated_at' => now()]);
if ($affected) {
    echo "Updated kamar {$id} gambar => {$file}\n";
    exit(0);
}
echo "No kamar updated.\n";
exit(1);

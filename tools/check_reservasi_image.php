<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

$id = $argv[1] ?? null;
if (!$id) {
    $row = DB::table('reservasis')->orderBy('id', 'desc')->first();
} else {
    $row = DB::table('reservasis')->where('id', $id)->first();
}

if (!$row) {
    echo "No reservation found.\n";
    exit(1);
}

$reservasi = App\Models\Reservasi::with('kamar')->find($row->id);
if (!$reservasi) {
    echo "Reservasi model not found.\n";
    exit(1);
}

echo "Reservasi ID: {$reservasi->id}\n";
echo "Kode Booking: {$reservasi->kode_booking}\n";
echo "Kamar ID: {$reservasi->kamar->id}\n";
echo "Kamar nama: {$reservasi->kamar->nama_kamar}\n";
echo "Kamar gambar field: ".($reservasi->kamar->gambar ?? 'NULL')."\n";

$g = $reservasi->kamar->gambar ?? null;
if ($g) {
    $exists = Storage::disk('public')->exists($g) ? 'YES' : 'NO';
    $url = Storage::disk('public')->url($g);
    echo "Storage public exists: {$exists}\n";
    echo "Storage url: {$url}\n";
    $full = Storage::disk('public')->path($g);
    echo "Full path: {$full}\n";
    echo "File exists on FS: " . (file_exists($full) ? 'YES' : 'NO') . "\n";
} else {
    echo "No kamar gambar set.\n";
}

exit(0);

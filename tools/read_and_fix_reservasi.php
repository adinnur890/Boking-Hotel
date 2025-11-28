<?php
// Read and optionally fix a single reservasi record.
// Usage: php tools/read_and_fix_reservasi.php [reservasi_id]

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

$argv = $_SERVER['argv'];
if (!isset($argv[1])) {
    echo "Usage: php tools/read_and_fix_reservasi.php [reservasi_id]\n";
    exit(1);
}
$id = (int)$argv[1];

$res = DB::table('reservasis')->where('id', $id)->first();
if (!$res) {
    echo "Reservasi id={$id} not found.\n";
    exit(1);
}

// Find kamar price
$kamar = DB::table('kamars')->where('id', $res->id_kamar ?? $res->id_kamar ?? $res->id_kamar)->first();
$harga = $kamar->harga ?? ($res->harga ?? null);
if (!$harga) {
    echo "Cannot determine kamar price for reservasi id={$id}.\n";
    exit(1);
}

$ci = Carbon::parse($res->tgl_checkin);
$co = Carbon::parse($res->tgl_checkout);
$days = max(1, $co->diffInDays($ci));

$computed_subtotal = (int) round($harga * $days);
$computed_pajak = (int) round($computed_subtotal * 0.10);
$computed_biaya_admin = (int) round($computed_subtotal * 0.02);
$computed_total = $computed_subtotal + $computed_pajak + $computed_biaya_admin;

echo "Reservasi id={$id} current values:\n";
if (Schema::hasColumn('reservasis', 'subtotal')) echo "  - subtotal (stored): " . ($res->subtotal ?? 'NULL') . "\n";
if (Schema::hasColumn('reservasis', 'pajak')) echo "  - pajak (stored): " . ($res->pajak ?? 'NULL') . "\n";
if (Schema::hasColumn('reservasis', 'biaya_admin')) echo "  - biaya_admin (stored): " . ($res->biaya_admin ?? 'NULL') . "\n";
echo "  - total_harga (stored): " . ($res->total_harga ?? 'NULL') . "\n";

echo "\nComputed from kamar harga={$harga} x days={$days}:\n";
echo "  - subtotal (computed): {$computed_subtotal}\n";
echo "  - pajak (10%): {$computed_pajak}\n";
echo "  - biaya_admin (2%): {$computed_biaya_admin}\n";
echo "  - total (computed): {$computed_total}\n\n";

$needsFix = false;
if (($res->total_harga ?? 0) != $computed_total) $needsFix = true;
if (Schema::hasColumn('reservasis', 'subtotal') && (($res->subtotal ?? 0) != $computed_subtotal)) $needsFix = true;
if (Schema::hasColumn('reservasis', 'pajak') && (($res->pajak ?? 0) != $computed_pajak)) $needsFix = true;
if (Schema::hasColumn('reservasis', 'biaya_admin') && (($res->biaya_admin ?? 0) != $computed_biaya_admin)) $needsFix = true;

if (!$needsFix) {
    echo "No fix needed. Stored values match computed values.\n";
    exit(0);
}

// Backup current row to JSON
$backupPath = __DIR__ . '/backup_reservasi_single_' . date('Ymd_His') . '.json';
file_put_contents($backupPath, json_encode($res, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));

echo "Backup of current row written to: {$backupPath}\n";

// Prepare update array
$update = ['total_harga' => $computed_total, 'updated_at' => now()];
if (Schema::hasColumn('reservasis', 'subtotal')) $update['subtotal'] = $computed_subtotal;
if (Schema::hasColumn('reservasis', 'pajak')) $update['pajak'] = $computed_pajak;
if (Schema::hasColumn('reservasis', 'biaya_admin')) $update['biaya_admin'] = $computed_biaya_admin;

// Apply update
DB::table('reservasis')->where('id', $id)->update($update);

echo "Applied updates to reservasi id={$id}:\n";
foreach ($update as $k => $v) {
    if ($k === 'updated_at') continue;
    echo "  - {$k}: {$v}\n";
}

// Clear compiled views
echo "Clearing compiled views...\n";
passthru('php artisan view:clear');

echo "Done. Please refresh the invoice page in browser.\n";
return 0;

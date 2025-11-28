<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Reservasi;
use Carbon\Carbon;

echo "Preparing to fix reservation totals (matching subtotal + pajak10% + biaya_admin2%)...\n\n";

$reservasis = Reservasi::with('kamar')->latest()->limit(200)->get();

$toFix = [];
foreach ($reservasis as $r) {
    $checkin = Carbon::parse($r->tgl_checkin);
    $checkout = Carbon::parse($r->tgl_checkout);
    $malam = $checkout->diffInDays($checkin);
    if ($malam < 1) $malam = 1;

    $calculatedSubtotal = ($r->subtotal && (float)$r->subtotal > 0) ? (float)$r->subtotal : (($r->kamar->harga ?? 0) * $malam);
    $expectedPajak = (int) round($calculatedSubtotal * 0.10);
    $expectedBiayaAdmin = (int) round($calculatedSubtotal * 0.02);
    $expectedTotal = $calculatedSubtotal + $expectedPajak + $expectedBiayaAdmin;

    $storedBiaya = isset($r->biaya_admin) ? (int) round($r->biaya_admin) : null;
    $storedTotal = isset($r->total_harga) ? (int) round($r->total_harga) : null;

    $biayaMatch = ($storedBiaya === null) || ($storedBiaya === $expectedBiayaAdmin);
    $totalMatch = ($storedTotal === null) || ($storedTotal === $expectedTotal);

    if (!($biayaMatch && $totalMatch)) {
        $toFix[] = [
            'model' => $r,
            'id' => $r->id,
            'kode' => $r->kode_booking,
            'calculated_subtotal' => $calculatedSubtotal,
            'expected_pajak' => $expectedPajak,
            'expected_biaya_admin' => $expectedBiayaAdmin,
            'expected_total' => $expectedTotal,
            'stored_biaya_admin' => $storedBiaya,
            'stored_total_harga' => $storedTotal,
            'malam' => $malam,
        ];
    }
}

if (empty($toFix)) {
    echo "No reservations need fixing.\n";
    exit(0);
}

echo "Found " . count($toFix) . " reservations to fix. Preparing backup and applying updates...\n\n";

// Backup current values
$backup = [];
foreach ($toFix as $t) {
    $r = $t['model'];
    $backup[] = [
        'id' => $r->id,
        'kode' => $r->kode_booking,
        'subtotal' => $r->subtotal,
        'pajak' => $r->pajak,
        'biaya_admin' => $r->biaya_admin,
        'total_harga' => $r->total_harga,
        'status' => $r->status,
    ];
}

$ts = Carbon::now()->format('Ymd_His');
$backupFile = __DIR__ . "/backup_reservasi_totals_{$ts}.json";
file_put_contents($backupFile, json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "Backup written to: {$backupFile}\n\n";

// Apply updates
$changed = [];
foreach ($toFix as $t) {
    $r = $t['model'];
    $newSubtotal = $t['calculated_subtotal'];
    $newPajak = $t['expected_pajak'];
    $newBiayaAdmin = $t['expected_biaya_admin'];
    $newTotal = $t['expected_total'];

    $old = [
        'subtotal' => $r->subtotal,
        'pajak' => $r->pajak,
        'biaya_admin' => $r->biaya_admin,
        'total_harga' => $r->total_harga,
    ];

    // Update model
    $r->subtotal = $newSubtotal;
    $r->pajak = $newPajak;
    $r->biaya_admin = $newBiayaAdmin;
    $r->total_harga = $newTotal;
    $r->save();

    $changed[] = [
        'id' => $r->id,
        'kode' => $r->kode_booking,
        'old' => $old,
        'new' => [
            'subtotal' => $newSubtotal,
            'pajak' => $newPajak,
            'biaya_admin' => $newBiayaAdmin,
            'total_harga' => $newTotal,
        ],
    ];
}

// Print summary
echo "Updates applied (" . count($changed) . "):\n\n";
foreach ($changed as $c) {
    echo "ID: {$c['id']} | Kode: {$c['kode']}\n";
    echo "  - subtotal: " . (isset($c['old']['subtotal'])?number_format($c['old']['subtotal'],0,',','.'):"(null)") . " -> " . number_format($c['new']['subtotal'],0,',','.') . "\n";
    echo "  - pajak: " . (isset($c['old']['pajak'])?number_format($c['old']['pajak'],0,',','.'):"(null)") . " -> " . number_format($c['new']['pajak'],0,',','.') . "\n";
    echo "  - biaya_admin: " . (isset($c['old']['biaya_admin'])?number_format($c['old']['biaya_admin'],0,',','.'):"(null)") . " -> " . number_format($c['new']['biaya_admin'],0,',','.') . "\n";
    echo "  - total_harga: " . (isset($c['old']['total_harga'])?number_format($c['old']['total_harga'],0,',','.'):"(null)") . " -> " . number_format($c['new']['total_harga'],0,',','.') . "\n";
    echo "----------------------------------------------\n";
}

echo "\nDone. Clearing compiled views...\n";

// Clear view cache
passthru('php artisan view:clear');

echo "Views cleared. All invoice totals should now reflect subtotal + pajak + biaya_admin.\n";

echo "Backup file available: {$backupFile}\n";

return 0;

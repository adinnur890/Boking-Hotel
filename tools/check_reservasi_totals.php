<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Reservasi;
use Carbon\Carbon;

echo "Scanning latest 200 reservasi for total mismatches...\n\n";

$reservasis = Reservasi::with('kamar')->latest()->limit(200)->get();

$problems = [];
foreach ($reservasis as $r) {
    $checkin = Carbon::parse($r->tgl_checkin);
    $checkout = Carbon::parse($r->tgl_checkout);
    $malam = $checkout->diffInDays($checkin);
    if ($malam < 1) $malam = 1;

    $calculatedSubtotal = ($r->subtotal && (float)$r->subtotal > 0) ? (float)$r->subtotal : (($r->kamar->harga ?? 0) * $malam);
    $expectedPajak = round($calculatedSubtotal * 0.10);
    $expectedBiayaAdmin = round($calculatedSubtotal * 0.02);
    $expectedTotal = $calculatedSubtotal + $expectedPajak + $expectedBiayaAdmin;

    $storedBiaya = isset($r->biaya_admin) ? (int) round($r->biaya_admin) : null;
    $storedTotal = isset($r->total_harga) ? (int) round($r->total_harga) : null;

    $biayaMatch = ($storedBiaya === null) || ($storedBiaya === $expectedBiayaAdmin);
    $totalMatch = ($storedTotal === null) || ($storedTotal === $expectedTotal);

    if (!($biayaMatch && $totalMatch)) {
        $problems[] = [
            'id' => $r->id,
            'kode' => $r->kode_booking,
            'kamar' => $r->kamar->nama_kamar ?? 'N/A',
            'checkin' => $r->tgl_checkin,
            'checkout' => $r->tgl_checkout,
            'malam' => $malam,
            'calculated_subtotal' => $calculatedSubtotal,
            'expected_pajak' => $expectedPajak,
            'expected_biaya_admin' => $expectedBiayaAdmin,
            'expected_total' => $expectedTotal,
            'stored_biaya_admin' => $storedBiaya,
            'stored_total_harga' => $storedTotal,
            'status' => $r->status,
            'pelanggan_id' => $r->id_pelanggan,
        ];
    }
}

if (empty($problems)) {
    echo "No mismatches found in latest 200 reservasi.\n";
    exit(0);
}

echo "Found " . count($problems) . " reservations with potential mismatches:\n\n";
foreach ($problems as $p) {
    echo "ID: {$p['id']} | Kode: {$p['kode']} | Kamar: {$p['kamar']} | {$p['checkin']} -> {$p['checkout']} (" . $p['malam'] . " malam)\n";
}

// Print details table
foreach ($problems as $p) {
    echo "----------------------------------------------\n";
    echo "Reservasi ID: {$p['id']} (Kode: {$p['kode']})\n";
    echo "Kamar: {$p['kamar']} | Periode: {$p['checkin']} -> {$p['checkout']} ({$p['malam']} malam)\n";
    echo "Calculated: Subtotal=Rp " . number_format($p['calculated_subtotal'],0,',','.') . ", Pajak=Rp " . number_format($p['expected_pajak'],0,',','.') . ", Biaya Admin=Rp " . number_format($p['expected_biaya_admin'],0,',','.') . ", Total=Rp " . number_format($p['expected_total'],0,',','.') . "\n";
    echo "Stored: Biaya Admin=Rp " . ($p['stored_biaya_admin']!==null?number_format($p['stored_biaya_admin'],0,',','.'):"(null)") . ", Total=Rp " . ($p['stored_total_harga']!==null?number_format($p['stored_total_harga'],0,',','.'):"(null)") . "\n";
    echo "Status: {$p['status']} | Pelanggan ID: {$p['pelanggan_id']}\n";
}

echo "\nIf you want, I can update the stored values to match the calculated totals for any of the above IDs.\n";

return 0;

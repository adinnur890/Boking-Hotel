<?php
// Compare reservation total_harga vs payments (sum of pembayaran.jumlah)
// Usage: php tools/check_paid_vs_total.php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$statuses = ['paid','confirmed','checked_in','checked_out'];
$rows = DB::table('reservasis')
    ->whereIn('status', $statuses)
    ->orderBy('id', 'desc')
    ->limit(200)
    ->get();

if ($rows->isEmpty()) {
    echo "No reservations with paid statuses found.\n";
    exit(0);
}

$report = [];
foreach ($rows as $r) {
    $paid = DB::table('pembayarans')->where('id_reservasi', $r->id)->sum('jumlah');
    $paid = (int)$paid;
    $total = (int)round($r->total_harga ?? 0);
    $match = ($paid === $total);
    $report[] = [
        'id' => $r->id,
        'kode' => $r->kode_booking ?? '',
        'status' => $r->status,
        'total_harga' => $total,
        'paid' => $paid,
        'match' => $match,
    ];
}

echo "Paid reservations vs stored totals:\n\n";
$bad = 0;
foreach ($report as $row) {
    $ok = $row['match'] ? 'OK' : 'MISMATCH';
    if (!$row['match']) $bad++;
    echo "ID: {$row['id']} | Kode: {$row['kode']} | Status: {$row['status']} | Total: Rp " . number_format($row['total_harga'],0,',','.') . " | Paid: Rp " . number_format($row['paid'],0,',','.') . " => {$ok}\n";
}

if ($bad === 0) {
    echo "\nAll checked reservations have payments equal to stored totals.\n";
} else {
    echo "\nFound {$bad} reservations where paid amount differs from stored total.\n";
    echo "If you want, I can back up and adjust payments or totals for specific IDs.\n";
}

return 0;

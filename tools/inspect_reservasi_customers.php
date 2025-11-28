<?php
// Inspect latest reservations and print customer fields for verification
// Usage: php tools/inspect_reservasi_customers.php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$limit = 10;

// Determine which columns actually exist to avoid SQL errors
$desired = ['id','kode_reservasi','id_pelanggan','nama_pemesan','email_pemesan','no_telepon_pemesan','jumlah_dewasa','jumlah_anak','created_at'];
$cols = array_values(array_filter($desired, function($c) {
    return Schema::hasColumn('reservasis', $c);
}));

if (empty($cols)) {
    echo "No usable columns found on `reservasis` table.\n";
    exit(0);
}

$rows = DB::table('reservasis')
    ->select($cols)
    ->orderBy('id','desc')
    ->limit($limit)
    ->get();

if ($rows->isEmpty()) {
    echo "No reservations found.\n";
    exit(0);
}

echo "Latest {$limit} reservations (columns: " . implode(', ', $cols) . ")\n";
foreach ($rows as $r) {
    $out = [];
    foreach ($cols as $c) {
        $out[] = isset($r->{$c}) ? (string)$r->{$c} : '-';
    }
    echo "- " . implode(' | ', $out) . "\n";
}

return 0;

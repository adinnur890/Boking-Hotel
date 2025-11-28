<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "========== DATABASE SCHEMA CHECK ==========\n\n";

// Check pelanggans columns
echo "📋 Pelanggans Columns:\n";
if (Schema::hasTable('pelanggans')) {
    $columns = Schema::getColumnListing('pelanggans');
    foreach ($columns as $col) {
        echo "   - $col\n";
    }
} else {
    echo "   Table does not exist\n";
}

echo "\n📋 Reservasis Columns:\n";
$columns = Schema::getColumnListing('reservasis');
foreach ($columns as $col) {
    echo "   - $col\n";
}

echo "\n========== CHECK EXISTING DATA ==========\n\n";

echo "👥 Users:\n";
$users = DB::table('users')->get();
foreach ($users as $u) {
    echo "   ID: {$u->id} | Name: {$u->name}\n";
}

echo "\n👤 Pelanggans (ALL COLUMNS):\n";
$pelanggans = DB::table('pelanggans')->limit(5)->get();
if (count($pelanggans) > 0) {
    echo "   Data found:\n";
    foreach ($pelanggans as $p) {
        echo "   " . json_encode($p) . "\n";
    }
} else {
    echo "   EMPTY - NO DATA\n";
}

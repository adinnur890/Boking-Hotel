<?php
// Table Structure Checker
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔍 DATABASE STRUCTURE CHECK\n";
echo "===========================\n\n";

$tables = ['kamars', 'reservasis', 'checkouts', 'tipe_kamars', 'users'];

foreach ($tables as $table) {
    try {
        echo "📋 Table: {$table}\n";
        $columns = DB::select("SHOW COLUMNS FROM {$table}");
        foreach ($columns as $col) {
            echo "   - {$col->Field} ({$col->Type})\n";
        }
        echo "\n";
    } catch (Exception $e) {
        echo "   ❌ Error: {$e->getMessage()}\n\n";
    }
}

echo "✅ Structure check complete!\n";
?>
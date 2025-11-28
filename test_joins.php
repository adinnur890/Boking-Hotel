<?php
// Test JOIN Queries
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔍 TESTING JOIN QUERIES\n";
echo "=======================\n\n";

try {
    echo "1. Testing checkouts table structure...\n";
    $checkoutColumns = DB::select("SHOW COLUMNS FROM checkouts");
    foreach ($checkoutColumns as $col) {
        if (strpos($col->Field, 'reservasi') !== false) {
            echo "   ✅ Found: {$col->Field}\n";
        }
    }
    
    echo "\n2. Testing JOIN query...\n";
    $joinTest = DB::table('checkouts')
        ->join('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
        ->select('checkouts.id', 'checkouts.total_bill', 'reservasis.kode_booking')
        ->limit(1)
        ->get();
    
    echo "   ✅ JOIN query successful!\n";
    if ($joinTest->count() > 0) {
        echo "   Sample result: " . json_encode($joinTest->first()) . "\n";
    }
    
    echo "\n3. Testing revenue calculation...\n";
    $revenue = DB::table('checkouts')
        ->join('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
        ->where('checkouts.total_bill', '>', 0)
        ->sum('reservasis.total_harga');
    
    echo "   ✅ Revenue calculation: Rp " . number_format($revenue) . "\n";
    
    echo "\n✅ ALL JOIN TESTS PASSED!\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
<?php
// Test Financial Report Query with Different JOIN Columns
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🧪 TESTING FINANCIAL REPORT QUERY\n";
echo "=================================\n\n";

$startDate = now()->startOfMonth()->toDateString();
$endDate = now()->toDateString();

// Possible JOIN column names
$possibleColumns = ['id_tipe_kamar', 'tipe_kamar_id', 'id_tipe', 'tipe_id', 'type_id'];

foreach ($possibleColumns as $column) {
    echo "Testing JOIN with kamars.{$column}:\n";
    
    try {
        $result = DB::table('checkouts')
            ->join('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
            ->join('kamars', 'reservasis.id_kamar', '=', 'kamars.id')
            ->leftJoin('tipe_kamars', "kamars.{$column}", '=', 'tipe_kamars.id')
            ->whereBetween('checkouts.created_at', [$startDate, $endDate])
            ->selectRaw('COALESCE(tipe_kamars.nama_tipe, "Standard") as tipe, COUNT(*) as bookings, SUM(checkouts.total_bill) as revenue')
            ->groupBy('tipe_kamars.id', 'tipe_kamars.nama_tipe')
            ->get();
        
        echo "   ✅ SUCCESS with '{$column}'\n";
        echo "   Results: {$result->count()} room types\n";
        
        foreach ($result as $type) {
            echo "   - {$type->tipe}: {$type->bookings} bookings\n";
        }
        
        echo "\n🎯 CORRECT JOIN COLUMN: kamars.{$column}\n";
        break;
        
    } catch (Exception $e) {
        echo "   ❌ FAILED: " . $e->getMessage() . "\n";
    }
    
    echo "\n";
}

// Fallback: Simple query without tipe_kamars
echo "🔄 FALLBACK: Query without room types:\n";
try {
    $fallback = DB::table('checkouts')
        ->join('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
        ->join('kamars', 'reservasis.id_kamar', '=', 'kamars.id')
        ->whereBetween('checkouts.created_at', [$startDate, $endDate])
        ->selectRaw('"All Rooms" as tipe, COUNT(*) as bookings, SUM(checkouts.total_bill) as revenue')
        ->get();
    
    echo "   ✅ Fallback successful\n";
    foreach ($fallback as $result) {
        echo "   - {$result->tipe}: {$result->bookings} bookings, Rp " . number_format($result->revenue) . "\n";
    }
    
} catch (Exception $e) {
    echo "   ❌ Fallback failed: " . $e->getMessage() . "\n";
}
?>
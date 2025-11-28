<?php
// Fix Financial Report Query
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔧 FIXING FINANCIAL REPORT QUERY\n";
echo "================================\n\n";

try {
    echo "1. 🔍 CHECKING TIPE_KAMARS STRUCTURE:\n";
    
    $columns = DB::select("SHOW COLUMNS FROM tipe_kamars");
    $nameColumn = null;
    
    foreach ($columns as $col) {
        echo "   - {$col->Field}\n";
        if (in_array($col->Field, ['nama', 'name', 'tipe', 'jenis_kamar', 'nama_tipe'])) {
            $nameColumn = $col->Field;
        }
    }
    
    if ($nameColumn) {
        echo "\n✅ Found name column: '{$nameColumn}'\n";
    } else {
        echo "\n❌ No name column found, using fallback\n";
        $nameColumn = 'nama'; // Default assumption
    }
    
    echo "\n2. 🧪 TESTING FINANCIAL REPORT QUERY:\n";
    
    $startDate = now()->startOfMonth()->toDateString();
    $endDate = now()->toDateString();
    
    // Test the query
    $roomTypeRevenue = DB::table('checkouts')
        ->join('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
        ->join('kamars', 'reservasis.id_kamar', '=', 'kamars.id')
        ->leftJoin('tipe_kamars', 'kamars.id_tipe_kamar', '=', 'tipe_kamars.id')
        ->whereBetween('checkouts.created_at', [$startDate, $endDate])
        ->selectRaw("COALESCE(tipe_kamars.{$nameColumn}, 'Standard') as tipe, COUNT(*) as bookings, SUM(checkouts.total_bill) as revenue")
        ->groupBy('tipe_kamars.id', "tipe_kamars.{$nameColumn}")
        ->get();
    
    echo "   ✅ Query executed successfully\n";
    echo "   Results: {$roomTypeRevenue->count()} room types\n";
    
    foreach ($roomTypeRevenue as $type) {
        echo "   - {$type->tipe}: {$type->bookings} bookings, Rp " . number_format($type->revenue) . "\n";
    }
    
    echo "\n3. 📝 RECOMMENDED FIX:\n";
    echo "   Update DashboardController.php line 126:\n";
    echo "   Change: 'tipe_kamars.nama'\n";
    echo "   To: 'tipe_kamars.{$nameColumn}'\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    
    echo "\n🔧 FALLBACK SOLUTION:\n";
    echo "   Use LEFT JOIN and remove tipe_kamars dependency\n";
    echo "   Or create missing tipe_kamars records\n";
}
?>
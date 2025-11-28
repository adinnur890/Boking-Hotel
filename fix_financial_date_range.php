<?php
// Fix Financial Report Date Range Issue
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "📅 FIXING FINANCIAL REPORT DATE RANGE\n";
echo "====================================\n\n";

try {
    echo "1. 🔍 ANALYZING CHECKOUT DATES:\n";
    
    $checkoutDates = DB::table('checkouts')
        ->selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(total_bill) as revenue')
        ->groupBy('date')
        ->orderBy('date', 'desc')
        ->limit(10)
        ->get();
    
    echo "   Recent checkout dates:\n";
    foreach ($checkoutDates as $date) {
        echo "   - {$date->date}: {$date->count} checkouts, Rp " . number_format($date->revenue) . "\n";
    }
    
    if ($checkoutDates->isEmpty()) {
        echo "   ⚠️  No checkouts found in database\n";
        return;
    }
    
    $latestDate = $checkoutDates->first()->date;
    $oldestDate = $checkoutDates->last()->date;
    
    echo "\n2. 📊 RECOMMENDED DATE RANGE:\n";
    echo "   Latest checkout: {$latestDate}\n";
    echo "   Oldest checkout: {$oldestDate}\n";
    echo "   Suggested range: {$oldestDate} to {$latestDate}\n";
    
    echo "\n3. 🧪 TESTING WITH ACTUAL DATA RANGE:\n";
    
    $roomTypeRevenue = DB::table('checkouts')
        ->join('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
        ->join('kamars', 'reservasis.id_kamar', '=', 'kamars.id')
        ->leftJoin('tipe_kamars', 'kamars.tipe_kamar_id', '=', 'tipe_kamars.id')
        ->whereBetween('checkouts.created_at', [$oldestDate, $latestDate])
        ->selectRaw('COALESCE(tipe_kamars.nama_tipe, "Standard") as tipe, COUNT(*) as bookings, SUM(checkouts.total_bill) as revenue')
        ->groupBy('tipe_kamars.id', 'tipe_kamars.nama_tipe')
        ->get();
    
    echo "   ✅ Query with actual data range:\n";
    foreach ($roomTypeRevenue as $type) {
        echo "   - {$type->tipe}: {$type->bookings} bookings, Rp " . number_format($type->revenue) . "\n";
    }
    
    echo "\n4. 🔧 SUGGESTED FIX FOR DASHBOARDCONTROLLER:\n";
    echo "   Change default date range from:\n";
    echo "   \$startDate = now()->startOfMonth()->toDateString();\n";
    echo "   \$endDate = now()->toDateString();\n";
    echo "\n   To:\n";
    echo "   \$startDate = '{$oldestDate}';\n";
    echo "   \$endDate = '{$latestDate}';\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
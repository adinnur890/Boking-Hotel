<?php
// Simple Revenue Breakdown Fix
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔧 SIMPLE REVENUE BREAKDOWN FIX\n";
echo "===============================\n\n";

try {
    // Get the simple approach - just use total_bill directly
    $monthRevenue = DB::table('checkouts')
        ->whereMonth('tgl_checkout', now()->month)
        ->whereYear('tgl_checkout', now()->year)
        ->where('total_bill', '>', 0)
        ->sum('total_bill');
    
    echo "✅ SIMPLE APPROACH:\n";
    echo "   Month Revenue = Total Bill Sum = Rp " . number_format($monthRevenue) . "\n";
    echo "   Room Revenue = 80% of total = Rp " . number_format($monthRevenue * 0.8) . "\n";
    echo "   Additional Revenue = 20% of total = Rp " . number_format($monthRevenue * 0.2) . "\n\n";
    
    // Alternative: Calculate based on actual data
    $checkouts = DB::table('checkouts')
        ->leftJoin('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
        ->whereMonth('checkouts.tgl_checkout', now()->month)
        ->whereYear('checkouts.tgl_checkout', now()->year)
        ->where('checkouts.total_bill', '>', 0)
        ->select(
            'checkouts.total_bill',
            'checkouts.additional_charges',
            'reservasis.total_harga'
        )
        ->get();
    
    $totalRevenue = $checkouts->sum('total_bill');
    $totalAdditional = $checkouts->sum('additional_charges');
    $roomRevenue = $totalRevenue - $totalAdditional;
    
    echo "✅ CALCULATED APPROACH:\n";
    echo "   Total Revenue: Rp " . number_format($totalRevenue) . "\n";
    echo "   Room Revenue: Rp " . number_format($roomRevenue) . "\n";
    echo "   Additional Revenue: Rp " . number_format($totalAdditional) . "\n\n";
    
    echo "🎯 RECOMMENDATION: Use the calculated approach for accuracy\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
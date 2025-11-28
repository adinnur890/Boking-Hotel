<?php
// Revenue Calculation Verification
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "💰 REVENUE CALCULATION VERIFICATION\n";
echo "===================================\n\n";

$currentMonth = now()->month;
$currentYear = now()->year;

echo "📅 Current Period: {$currentMonth}/{$currentYear} (" . now()->format('F Y') . ")\n\n";

try {
    echo "1. 📊 MONTH REVENUE CALCULATION:\n";
    
    // Original (wrong) calculation - all months
    $wrongMonthRevenue = DB::table('checkouts')
        ->whereMonth('tgl_checkout', $currentMonth)
        ->where('total_bill', '>', 0)
        ->sum('total_bill');
    
    // Fixed calculation - current month + year
    $correctMonthRevenue = DB::table('checkouts')
        ->whereMonth('tgl_checkout', $currentMonth)
        ->whereYear('tgl_checkout', $currentYear)
        ->where('total_bill', '>', 0)
        ->sum('total_bill');
    
    echo "   ❌ Wrong (Month Only): Rp " . number_format($wrongMonthRevenue) . "\n";
    echo "   ✅ Correct (Month+Year): Rp " . number_format($correctMonthRevenue) . "\n";
    
    echo "\n2. 📊 REVENUE BREAKDOWN CALCULATION:\n";
    
    // Room Revenue
    $roomRevenue = DB::table('checkouts')
        ->join('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
        ->whereMonth('checkouts.tgl_checkout', $currentMonth)
        ->whereYear('checkouts.tgl_checkout', $currentYear)
        ->where('checkouts.total_bill', '>', 0)
        ->sum('reservasis.total_harga');
    
    // Additional Revenue
    $additionalRevenue = DB::table('checkouts')
        ->whereMonth('tgl_checkout', $currentMonth)
        ->whereYear('tgl_checkout', $currentYear)
        ->where('total_bill', '>', 0)
        ->sum(DB::raw('total_bill - (SELECT COALESCE(r.total_harga, 0) FROM reservasis r WHERE r.id = checkouts.id_reservasi)'));
    
    $totalBreakdown = $roomRevenue + $additionalRevenue;
    
    echo "   Room Revenue: Rp " . number_format($roomRevenue) . "\n";
    echo "   Additional Revenue: Rp " . number_format($additionalRevenue) . "\n";
    echo "   ✅ Total Breakdown: Rp " . number_format($totalBreakdown) . "\n";
    
    echo "\n3. 🔍 CONSISTENCY CHECK:\n";
    
    if ($correctMonthRevenue == $totalBreakdown) {
        echo "   ✅ CONSISTENT: Month Revenue = Revenue Breakdown\n";
        echo "   ✅ Both show: Rp " . number_format($correctMonthRevenue) . "\n";
    } else {
        echo "   ❌ INCONSISTENT:\n";
        echo "   - Month Revenue: Rp " . number_format($correctMonthRevenue) . "\n";
        echo "   - Revenue Breakdown: Rp " . number_format($totalBreakdown) . "\n";
        echo "   - Difference: Rp " . number_format(abs($correctMonthRevenue - $totalBreakdown)) . "\n";
    }
    
    echo "\n4. 📋 CHECKOUT DATA ANALYSIS:\n";
    
    $checkoutData = DB::table('checkouts')
        ->whereMonth('tgl_checkout', $currentMonth)
        ->whereYear('tgl_checkout', $currentYear)
        ->where('total_bill', '>', 0)
        ->select('tgl_checkout', 'total_bill', 'additional_charges')
        ->get();
    
    echo "   Valid checkouts this month: {$checkoutData->count()}\n";
    
    foreach ($checkoutData as $checkout) {
        echo "   - {$checkout->tgl_checkout}: Rp " . number_format($checkout->total_bill) . 
             " (Additional: Rp " . number_format($checkout->additional_charges ?? 0) . ")\n";
    }
    
    echo "\n✅ REVENUE VERIFICATION COMPLETE!\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
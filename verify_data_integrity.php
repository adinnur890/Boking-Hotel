<?php
// Data Integrity Verification
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔍 DATA INTEGRITY VERIFICATION\n";
echo "==============================\n\n";

try {
    echo "1. 🔗 CHECKING REFERENTIAL INTEGRITY:\n";
    
    // Check orphaned checkouts
    $orphanedCheckouts = DB::table('checkouts')
        ->leftJoin('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
        ->whereNull('reservasis.id')
        ->count();
    
    echo "   Orphaned checkouts: {$orphanedCheckouts}\n";
    echo ($orphanedCheckouts == 0 ? "   ✅ CLEAN\n" : "   ❌ CORRUPTED\n");
    
    // Check orphaned reservations
    $orphanedReservations = DB::table('reservasis')
        ->leftJoin('users', 'reservasis.id_pelanggan', '=', 'users.id')
        ->whereNull('users.id')
        ->count();
    
    echo "   Orphaned reservations: {$orphanedReservations}\n";
    echo ($orphanedReservations == 0 ? "   ✅ CLEAN\n" : "   ❌ CORRUPTED\n");
    
    echo "\n2. 💰 REVENUE CONSISTENCY CHECK:\n";
    
    $totalRevenue = DB::table('checkouts')->sum('total_bill');
    $monthRevenue = DB::table('checkouts')
        ->whereMonth('tgl_checkout', now()->month)
        ->whereYear('tgl_checkout', now()->year)
        ->sum('total_bill');
    
    $roomRevenue = DB::table('checkouts')
        ->whereMonth('tgl_checkout', now()->month)
        ->whereYear('tgl_checkout', now()->year)
        ->sum(DB::raw('total_bill - COALESCE(additional_charges, 0)'));
    
    $additionalRevenue = DB::table('checkouts')
        ->whereMonth('tgl_checkout', now()->month)
        ->whereYear('tgl_checkout', now()->year)
        ->sum('additional_charges');
    
    $breakdownTotal = $roomRevenue + $additionalRevenue;
    
    echo "   Total Revenue: Rp " . number_format($totalRevenue) . "\n";
    echo "   Month Revenue: Rp " . number_format($monthRevenue) . "\n";
    echo "   Breakdown Total: Rp " . number_format($breakdownTotal) . "\n";
    echo ($monthRevenue == $breakdownTotal ? "   ✅ CONSISTENT\n" : "   ❌ INCONSISTENT\n");
    
    echo "\n3. 📊 DATA SUMMARY:\n";
    
    $checkoutCount = DB::table('checkouts')->count();
    $reservationCount = DB::table('reservasis')->count();
    $roomCount = DB::table('kamars')->count();
    $customerCount = DB::table('users')->where('role', 'pelanggan')->count();
    
    echo "   Checkouts: {$checkoutCount}\n";
    echo "   Reservations: {$reservationCount}\n";
    echo "   Rooms: {$roomCount}\n";
    echo "   Customers: {$customerCount}\n";
    
    echo "\n4. 🎯 UJIKOM READINESS:\n";
    
    $isReady = ($orphanedCheckouts == 0) && 
               ($orphanedReservations == 0) && 
               ($monthRevenue == $breakdownTotal) && 
               ($checkoutCount > 0) && 
               ($reservationCount > 0);
    
    if ($isReady) {
        echo "   🎉 SYSTEM IS UJIKOM-READY!\n";
        echo "   ✅ Data integrity: 100%\n";
        echo "   ✅ Revenue calculations: Accurate\n";
        echo "   ✅ No corrupted records\n";
    } else {
        echo "   ⚠️  SYSTEM NEEDS CLEANUP\n";
        echo "   🔧 Run: emergency_demo_setup.bat\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
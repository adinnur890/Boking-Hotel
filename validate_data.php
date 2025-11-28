<?php
// Quick Data Validation Script
// Run: php validate_data.php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "🔍 HOTEL DATA VALIDATION REPORT\n";
echo "================================\n\n";

// 1. Checkout Analysis
echo "📊 CHECKOUT RECORDS ANALYSIS:\n";
$totalCheckouts = DB::table('checkouts')->count();
$validCheckouts = DB::table('checkouts')->where('total_bill', '>', 0)->count();
$zeroCheckouts = DB::table('checkouts')->where('total_bill', '=', 0)->count();

echo "Total Checkouts: {$totalCheckouts}\n";
echo "Valid Checkouts: {$validCheckouts}\n";
echo "Zero Bill Checkouts: {$zeroCheckouts}\n\n";

// 2. Revenue Summary
echo "💰 REVENUE SUMMARY:\n";
$totalRevenue = DB::table('checkouts')->where('total_bill', '>', 0)->sum('total_bill');
$todayRevenue = DB::table('checkouts')
    ->whereDate('checkout_date', Carbon::today())
    ->where('total_bill', '>', 0)
    ->sum('total_bill');

echo "Total Revenue: Rp " . number_format($totalRevenue) . "\n";
echo "Today Revenue: Rp " . number_format($todayRevenue) . "\n\n";

// 3. Room Status
echo "🏨 ROOM STATUS:\n";
$roomStatus = DB::table('rooms')
    ->select('status', DB::raw('COUNT(*) as count'))
    ->groupBy('status')
    ->get();

foreach ($roomStatus as $status) {
    echo ucfirst($status->status) . ": {$status->count} rooms\n";
}

$totalRooms = DB::table('rooms')->count();
$occupiedRooms = DB::table('rooms')->where('status', 'occupied')->count();
$occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 2) : 0;
echo "Occupancy Rate: {$occupancyRate}%\n\n";

// 4. Data Issues
echo "⚠️  DATA ISSUES FOUND:\n";
$orphanedCheckouts = DB::table('checkouts')
    ->leftJoin('reservasis', 'checkouts.reservation_id', '=', 'reservasis.id')
    ->whereNull('reservasis.id')
    ->count();

echo "Orphaned Checkouts: {$orphanedCheckouts}\n";

// 5. Recommendations
echo "\n🔧 RECOMMENDATIONS:\n";
if ($zeroCheckouts > 0) {
    echo "- Run: php artisan fix:checkout-data\n";
}
if ($orphanedCheckouts > 0) {
    echo "- Clean up orphaned checkout records\n";
}
echo "- Verify reservation-checkout relationships\n";
echo "- Update room status if needed\n";

echo "\n✅ Validation Complete!\n";
?>
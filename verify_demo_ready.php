<?php
// Quick Demo Readiness Verification
// Run: php verify_demo_ready.php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "🎯 DEMO READINESS CHECK\n";
echo "======================\n\n";

// Check 1: Valid Checkouts
$validCheckouts = DB::table('checkouts')->where('total_bill', '>', 0)->count();
$zeroCheckouts = DB::table('checkouts')->where('total_bill', '=', 0)->count();

echo "✅ Checkout Data:\n";
echo "   Valid records: {$validCheckouts}\n";
echo "   Zero bill records: {$zeroCheckouts}\n";
echo ($zeroCheckouts == 0 ? "   ✅ CLEAN\n" : "   ❌ NEEDS CLEANUP\n");

// Check 2: Revenue Metrics
$totalRevenue = DB::table('checkouts')->where('total_bill', '>', 0)->sum('total_bill');
$todayRevenue = DB::table('checkouts')
    ->whereDate('tgl_checkout', Carbon::today())
    ->where('total_bill', '>', 0)
    ->sum('total_bill');

echo "\n💰 Revenue Metrics:\n";
echo "   Total: Rp " . number_format($totalRevenue) . "\n";
echo "   Today: Rp " . number_format($todayRevenue) . "\n";
echo ($totalRevenue > 0 ? "   ✅ READY\n" : "   ❌ NO DATA\n");

// Check 3: Room Status
$totalRooms = DB::table('kamars')->count();
$occupiedRooms = DB::table('kamars')->where('status', 'terisi')->count();
$occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 2) : 0;

echo "\n🏨 Room Status:\n";
echo "   Total rooms: {$totalRooms}\n";
echo "   Occupied: {$occupiedRooms}\n";
echo "   Occupancy: {$occupancyRate}%\n";
echo ($occupancyRate > 0 ? "   ✅ REALISTIC\n" : "   ❌ ALL EMPTY\n");

// Check 4: Demo Accounts
$ownerExists = DB::table('users')->where('email', 'owner@hotel.com')->exists();
$adminExists = DB::table('users')->where('email', 'admin@hotel.com')->exists();

echo "\n👤 Demo Accounts:\n";
echo "   Owner account: " . ($ownerExists ? "✅ EXISTS" : "❌ MISSING") . "\n";
echo "   Admin account: " . ($adminExists ? "✅ EXISTS" : "❌ MISSING") . "\n";

// Overall Status
$allReady = ($zeroCheckouts == 0) && ($totalRevenue > 0) && ($occupancyRate > 0) && $ownerExists && $adminExists;

echo "\n" . str_repeat("=", 30) . "\n";
echo ($allReady ? "🎉 DEMO READY! 🚀" : "⚠️  NEEDS SETUP") . "\n";
echo str_repeat("=", 30) . "\n";

if (!$allReady) {
    echo "\n🔧 Run: run_clean_demo.bat\n";
}
?>
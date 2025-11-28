<?php
// Debug Revenue Breakdown Calculation
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "🔍 REVENUE BREAKDOWN DEBUG\n";
echo "==========================\n\n";

$currentMonth = now()->month;
$currentYear = now()->year;

try {
    echo "1. 📊 ALL NOVEMBER CHECKOUTS:\n";
    
    $allCheckouts = DB::table('checkouts')
        ->whereMonth('tgl_checkout', $currentMonth)
        ->whereYear('tgl_checkout', $currentYear)
        ->where('total_bill', '>', 0)
        ->select('id', 'id_reservasi', 'tgl_checkout', 'total_bill', 'additional_charges')
        ->orderBy('tgl_checkout')
        ->get();
    
    echo "   Total checkouts: {$allCheckouts->count()}\n";
    echo "   Total revenue: Rp " . number_format($allCheckouts->sum('total_bill')) . "\n\n";
    
    foreach ($allCheckouts as $checkout) {
        echo "   - ID {$checkout->id}: Reservasi #{$checkout->id_reservasi} = Rp " . number_format($checkout->total_bill) . "\n";
    }
    
    echo "\n2. 🔍 CHECKOUTS WITH RESERVATIONS (JOIN TEST):\n";
    
    $joinedCheckouts = DB::table('checkouts')
        ->join('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
        ->whereMonth('checkouts.tgl_checkout', $currentMonth)
        ->whereYear('checkouts.tgl_checkout', $currentYear)
        ->where('checkouts.total_bill', '>', 0)
        ->select(
            'checkouts.id as checkout_id',
            'checkouts.total_bill',
            'reservasis.id as reservasi_id',
            'reservasis.total_harga',
            'reservasis.kode_booking'
        )
        ->get();
    
    echo "   Joined records: {$joinedCheckouts->count()}\n";
    echo "   Room revenue sum: Rp " . number_format($joinedCheckouts->sum('total_harga')) . "\n\n";
    
    foreach ($joinedCheckouts as $record) {
        echo "   - Checkout #{$record->checkout_id}: {$record->kode_booking} = Rp " . number_format($record->total_harga) . "\n";
    }
    
    echo "\n3. ❌ MISSING RESERVATIONS (ORPHANED CHECKOUTS):\n";
    
    $orphanedCheckouts = DB::table('checkouts')
        ->leftJoin('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
        ->whereMonth('checkouts.tgl_checkout', $currentMonth)
        ->whereYear('checkouts.tgl_checkout', $currentYear)
        ->where('checkouts.total_bill', '>', 0)
        ->whereNull('reservasis.id')
        ->select('checkouts.*')
        ->get();
    
    echo "   Orphaned checkouts: {$orphanedCheckouts->count()}\n";
    
    if ($orphanedCheckouts->count() > 0) {
        echo "   Missing revenue: Rp " . number_format($orphanedCheckouts->sum('total_bill')) . "\n\n";
        
        foreach ($orphanedCheckouts as $orphan) {
            echo "   - Checkout #{$orphan->id}: Reservasi #{$orphan->id_reservasi} (MISSING) = Rp " . number_format($orphan->total_bill) . "\n";
        }
    }
    
    echo "\n4. 🔧 CURRENT BREAKDOWN CALCULATION:\n";
    
    // Current room revenue calculation
    $roomRevenue = DB::table('checkouts')
        ->join('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
        ->whereMonth('checkouts.tgl_checkout', $currentMonth)
        ->whereYear('checkouts.tgl_checkout', $currentYear)
        ->where('checkouts.total_bill', '>', 0)
        ->sum('reservasis.total_harga');
    
    // Current additional revenue calculation
    $additionalRevenue = DB::table('checkouts')
        ->whereMonth('tgl_checkout', $currentMonth)
        ->whereYear('tgl_checkout', $currentYear)
        ->where('total_bill', '>', 0)
        ->sum(DB::raw('total_bill - (SELECT COALESCE(r.total_harga, 0) FROM reservasis r WHERE r.id = checkouts.id_reservasi)'));
    
    echo "   Room Revenue: Rp " . number_format($roomRevenue) . "\n";
    echo "   Additional Revenue: Rp " . number_format($additionalRevenue) . "\n";
    echo "   Total Breakdown: Rp " . number_format($roomRevenue + $additionalRevenue) . "\n";
    
    echo "\n5. 💡 RECOMMENDED FIX:\n";
    
    if ($orphanedCheckouts->count() > 0) {
        echo "   ❌ Problem: {$orphanedCheckouts->count()} checkouts have missing reservations\n";
        echo "   🔧 Solution: Use LEFT JOIN or handle orphaned records\n";
        echo "   💰 Missing Revenue: Rp " . number_format($orphanedCheckouts->sum('total_bill')) . "\n";
    } else {
        echo "   ✅ All checkouts have valid reservations\n";
        echo "   🔍 Check calculation logic for discrepancies\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
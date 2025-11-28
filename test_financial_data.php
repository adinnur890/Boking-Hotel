<?php
// Test Financial Report Data
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "📊 TESTING FINANCIAL REPORT DATA\n";
echo "================================\n\n";

try {
    $startDate = now()->startOfMonth()->toDateString();
    $endDate = now()->toDateString();

    echo "📅 Date Range: {$startDate} to {$endDate}\n\n";

    echo "1. 🔍 CHECKING BASE DATA:\n";

    $checkoutCount = DB::table('checkouts')->count();
    $reservationCount = DB::table('reservasis')->count();
    $roomCount = DB::table('kamars')->count();

    echo "   Total checkouts: {$checkoutCount}\n";
    echo "   Total reservations: {$reservationCount}\n";
    echo "   Total rooms: {$roomCount}\n";

    echo "\n2. 📊 CHECKOUTS IN DATE RANGE:\n";

    $dateRangeCheckouts = DB::table('checkouts')
        ->whereBetween('created_at', [$startDate, $endDate])
        ->count();

    $dateRangeRevenue = DB::table('checkouts')
        ->whereBetween('created_at', [$startDate, $endDate])
        ->sum('total_bill');

    echo "   Checkouts in range: {$dateRangeCheckouts}\n";
    echo "   Revenue in range: Rp " . number_format($dateRangeRevenue) . "\n";

    if ($dateRangeCheckouts == 0) {
        echo "\n⚠️  NO DATA IN CURRENT DATE RANGE!\n";
        echo "   Trying with all-time data...\n";

        $allTimeRevenue = DB::table('checkouts')->sum('total_bill');
        echo "   All-time revenue: Rp " . number_format($allTimeRevenue) . "\n";

        // Use all-time data for testing
        $startDate = '2020-01-01';
        $endDate = now()->addYear()->toDateString();
        echo "   Using extended range: {$startDate} to {$endDate}\n";
    }

    echo "\n3. 🧪 TESTING FINANCIAL QUERY:\n";

    $roomTypeRevenue = DB::table('checkouts')
        ->join('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
        ->join('kamars', 'reservasis.id_kamar', '=', 'kamars.id')
        ->leftJoin('tipe_kamars', 'kamars.tipe_kamar_id', '=', 'tipe_kamars.id')
        ->whereBetween('checkouts.created_at', [$startDate, $endDate])
        ->selectRaw('COALESCE(tipe_kamars.nama_tipe, "Standard") as tipe, COUNT(*) as bookings, SUM(checkouts.total_bill) as revenue')
        ->groupBy('tipe_kamars.id', 'tipe_kamars.nama_tipe')
        ->get();

    echo "   ✅ Query executed successfully\n";
    echo "   Room types found: {$roomTypeRevenue->count()}\n\n";

    if ($roomTypeRevenue->count() > 0) {
        echo "📋 ROOM TYPE BREAKDOWN:\n";
        foreach ($roomTypeRevenue as $type) {
            echo "   - {$type->tipe}: {$type->bookings} bookings, Rp " . number_format($type->revenue) . "\n";
        }
    } else {
        echo "⚠️  NO ROOM TYPE DATA FOUND\n";
        echo "   This might be due to:\n";
        echo "   - No checkouts in the date range\n";
        echo "   - Missing tipe_kamar_id in kamars table\n";
        echo "   - Broken relationships between tables\n";
    }

    echo "\n4. 🔗 CHECKING RELATIONSHIPS:\n";

    $joinTest = DB::table('kamars')
        ->leftJoin('tipe_kamars', 'kamars.tipe_kamar_id', '=', 'tipe_kamars.id')
        ->select('kamars.no_kamar', 'kamars.tipe_kamar_id', 'tipe_kamars.nama_tipe')
        ->limit(5)
        ->get();

    echo "   Sample room-type relationships:\n";
    foreach ($joinTest as $room) {
        echo "   - Room {$room->no_kamar}: tipe_id={$room->tipe_kamar_id}, type=" . ($room->nama_tipe ?? 'NULL') . "\n";
    }

} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>

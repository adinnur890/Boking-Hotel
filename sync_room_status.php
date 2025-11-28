<?php
// Room Status Synchronization Script
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "🔄 ROOM STATUS SYNCHRONIZATION\n";
echo "==============================\n\n";

try {
    echo "1. 🔍 Checking current room status...\n";
    
    // Get current room status
    $roomStatus = DB::table('kamars')
        ->select('status', DB::raw('COUNT(*) as count'))
        ->groupBy('status')
        ->get();
    
    echo "   Current room status:\n";
    foreach ($roomStatus as $status) {
        echo "   - {$status->status}: {$status->count} rooms\n";
    }
    
    echo "\n2. 🔧 Synchronizing room status with reservations...\n";
    
    // Reset all rooms to available first
    DB::table('kamars')->update(['status' => 'tersedia']);
    echo "   ✅ Reset all rooms to 'tersedia'\n";
    
    // Get active reservations (checked-in guests)
    $activeReservations = DB::table('reservasis')
        ->where('status', 'paid')
        ->whereDate('tgl_checkin', '<=', Carbon::today())
        ->whereDate('tgl_checkout', '>=', Carbon::today())
        ->get();
    
    echo "   Found {$activeReservations->count()} active reservations\n";
    
    // Update rooms with active guests
    foreach ($activeReservations as $reservation) {
        DB::table('kamars')
            ->where('id', $reservation->id_kamar)
            ->update(['status' => 'terisi']);
        echo "   ✅ Room {$reservation->id_kamar} set to 'terisi'\n";
    }
    
    // Get future reservations (reserved but not checked-in)
    $futureReservations = DB::table('reservasis')
        ->whereIn('status', ['paid', 'confirmed'])
        ->whereDate('tgl_checkin', '>', Carbon::today())
        ->get();
    
    echo "   Found {$futureReservations->count()} future reservations\n";
    
    // Update rooms with future reservations
    foreach ($futureReservations as $reservation) {
        // Only update if room is not already occupied
        $currentStatus = DB::table('kamars')
            ->where('id', $reservation->id_kamar)
            ->value('status');
            
        if ($currentStatus === 'tersedia') {
            DB::table('kamars')
                ->where('id', $reservation->id_kamar)
                ->update(['status' => 'dipesan']);
            echo "   ✅ Room {$reservation->id_kamar} set to 'dipesan'\n";
        }
    }
    
    echo "\n3. 📊 Final room status summary:\n";
    
    $finalStatus = DB::table('kamars')
        ->select('status', DB::raw('COUNT(*) as count'))
        ->groupBy('status')
        ->get();
    
    $totalRooms = DB::table('kamars')->count();
    $occupiedRooms = DB::table('kamars')->where('status', 'terisi')->count();
    $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 2) : 0;
    
    foreach ($finalStatus as $status) {
        echo "   - {$status->status}: {$status->count} rooms\n";
    }
    
    echo "\n🎯 OCCUPANCY METRICS:\n";
    echo "   Total Rooms: {$totalRooms}\n";
    echo "   Occupied Rooms: {$occupiedRooms}\n";
    echo "   Occupancy Rate: {$occupancyRate}%\n";
    
    echo "\n✅ ROOM STATUS SYNCHRONIZATION COMPLETE!\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
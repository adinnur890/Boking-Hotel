<?php
// SAFE EMERGENCY CLEANUP WITH TRANSACTION
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "🛡️  SAFE EMERGENCY CLEANUP\n";
echo "=========================\n\n";

try {
    // Use database transaction for safety
    DB::beginTransaction();
    
    echo "1. 🔍 PRE-CLEANUP ANALYSIS:\n";
    
    $checkinCount = DB::table('checkins')->count();
    $checkoutCount = DB::table('checkouts')->count();
    $reservationCount = DB::table('reservasis')->count();
    
    echo "   Current checkins: {$checkinCount}\n";
    echo "   Current checkouts: {$checkoutCount}\n";
    echo "   Current reservations: {$reservationCount}\n";
    
    echo "\n2. 🗑️  SAFE DELETION (respecting foreign keys):\n";
    
    // Step 1: Delete checkins (child of reservasis)
    $deletedCheckins = DB::table('checkins')->delete();
    echo "   ✅ Deleted {$deletedCheckins} checkin records\n";
    
    // Step 2: Delete checkouts (child of reservasis)  
    $deletedCheckouts = DB::table('checkouts')->delete();
    echo "   ✅ Deleted {$deletedCheckouts} checkout records\n";
    
    // Step 3: Delete reservations (parent table)
    $deletedReservations = DB::table('reservasis')->delete();
    echo "   ✅ Deleted {$deletedReservations} reservation records\n";
    
    // Step 4: Clean demo users
    $deletedUsers = DB::table('users')->where('email', 'LIKE', '%demo%')->delete();
    echo "   ✅ Deleted {$deletedUsers} demo users\n";
    
    // Step 5: Reset room status
    DB::table('kamars')->update(['status' => 'tersedia']);
    echo "   ✅ Reset all rooms to available\n";
    
    echo "\n3. 🏨 GENERATING FRESH DEMO DATA:\n";
    
    // Get rooms
    $rooms = DB::table('kamars')->limit(3)->get();
    
    if ($rooms->isEmpty()) {
        throw new Exception("No rooms available for demo data");
    }
    
    // Create demo customer
    $customerId = DB::table('users')->insertGetId([
        'name' => 'Demo Customer',
        'email' => 'demo@hotel.com',
        'password' => bcrypt('demo123'),
        'role' => 'pelanggan',
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    echo "   ✅ Created demo customer (ID: {$customerId})\n";
    
    // Create 3 demo reservations
    $demoData = [
        ['nights' => 2, 'room_price' => 500000, 'additional' => 50000, 'days_ago' => 0],
        ['nights' => 3, 'room_price' => 750000, 'additional' => 100000, 'days_ago' => 1],
        ['nights' => 1, 'room_price' => 1200000, 'additional' => 150000, 'days_ago' => 2]
    ];
    
    foreach ($demoData as $index => $data) {
        $checkoutDate = Carbon::today()->subDays($data['days_ago']);
        $checkinDate = $checkoutDate->copy()->subDays($data['nights']);
        $totalPrice = $data['room_price'] * $data['nights'];
        $totalBill = $totalPrice + $data['additional'];
        
        $kodeBooking = 'DEMO' . date('Ymd') . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
        
        // Create reservation
        $reservationId = DB::table('reservasis')->insertGetId([
            'kode_booking' => $kodeBooking,
            'id_pelanggan' => $customerId,
            'id_kamar' => $rooms[$index]->id,
            'tgl_checkin' => $checkinDate,
            'tgl_checkout' => $checkoutDate,
            'total_harga' => $totalPrice,
            'subtotal' => $totalPrice,
            'pajak' => $totalPrice * 0.1,
            'biaya_admin' => 25000,
            'nama_pemesan' => 'Demo Guest ' . ($index + 1),
            'email_pemesan' => 'guest' . ($index + 1) . '@demo.com',
            'no_telepon_pemesan' => '08123456' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
            'metode_pembayaran' => 'cash',
            'dp_dibayar' => $totalPrice,
            'status' => 'paid',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // Get or create resepsionis user
        $resepsionis = DB::table('users')->where('role', 'resepsionis')->first();
        if (!$resepsionis) {
            $resepsionisId = DB::table('users')->insertGetId([
                'name' => 'Demo Resepsionis',
                'email' => 'resepsionis@demo.com',
                'password' => bcrypt('demo123'),
                'role' => 'resepsionis',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        } else {
            $resepsionisId = $resepsionis->id;
        }
        
        // Create checkout
        DB::table('checkouts')->insert([
            'id_reservasi' => $reservationId,
            'id_resepsionis' => $resepsionisId,
            'tgl_checkout' => $checkoutDate,
            'total_bill' => $totalBill,
            'additional_charges' => $data['additional'],
            'status' => 'completed',
            'created_at' => $checkoutDate,
            'updated_at' => $checkoutDate,
        ]);
        
        echo "   ✅ Created {$kodeBooking}: Rp " . number_format($totalBill) . "\n";
    }
    
    // Commit transaction
    DB::commit();
    
    echo "\n4. 📊 FINAL VERIFICATION:\n";
    
    $finalRevenue = DB::table('checkouts')->sum('total_bill');
    $finalCheckouts = DB::table('checkouts')->count();
    $finalReservations = DB::table('reservasis')->count();
    
    echo "   ✅ Total Revenue: Rp " . number_format($finalRevenue) . "\n";
    echo "   ✅ Valid Checkouts: {$finalCheckouts}\n";
    echo "   ✅ Valid Reservations: {$finalReservations}\n";
    
    echo "\n🎉 SAFE CLEANUP COMPLETE!\n";
    echo "🎯 System ready for UJIKOM demo!\n";
    
} catch (Exception $e) {
    // Rollback on error
    DB::rollBack();
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "🔄 Transaction rolled back - no changes made\n";
}
?>
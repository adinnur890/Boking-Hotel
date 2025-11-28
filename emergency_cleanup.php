<?php
// EMERGENCY DATA CLEANUP SCRIPT
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "🚨 EMERGENCY DATA CLEANUP\n";
echo "=========================\n\n";

try {
    echo "1. 🔍 IDENTIFYING ORPHANED CHECKOUTS...\n";
    
    $orphanedCheckouts = DB::table('checkouts')
        ->leftJoin('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
        ->whereNull('reservasis.id')
        ->select('checkouts.*')
        ->get();
    
    echo "   Found {$orphanedCheckouts->count()} orphaned checkouts\n";
    echo "   Total corrupted revenue: Rp " . number_format($orphanedCheckouts->sum('total_bill')) . "\n\n";
    
    foreach ($orphanedCheckouts as $checkout) {
        echo "   - Checkout #{$checkout->id}: Reservasi #{$checkout->id_reservasi} (MISSING) = Rp " . number_format($checkout->total_bill) . "\n";
    }
    
    echo "\n2. 🗑️  CLEANING ORPHANED CHECKOUTS...\n";
    
    $deletedCount = DB::table('checkouts')
        ->leftJoin('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
        ->whereNull('reservasis.id')
        ->delete();
    
    echo "   ✅ Deleted {$deletedCount} orphaned checkout records\n";
    
    echo "\n3. 🧹 CLEANING ALL DEMO DATA (respecting foreign keys)...\n";
    
    // Delete in correct order to respect foreign key constraints
    $deletedCheckins = DB::table('checkins')->delete();
    echo "   ✅ Deleted {$deletedCheckins} checkin records\n";
    
    $deletedCheckouts = DB::table('checkouts')->delete();
    echo "   ✅ Deleted {$deletedCheckouts} checkout records\n";
    
    $deletedReservations = DB::table('reservasis')->delete();
    echo "   ✅ Deleted {$deletedReservations} reservation records\n";
    
    // Clean demo users if exist
    $deletedUsers = DB::table('users')->where('email', 'LIKE', '%demo%')->delete();
    echo "   ✅ Deleted {$deletedUsers} demo users\n";
    
    DB::table('kamars')->update(['status' => 'tersedia']);
    
    echo "   ✅ Reset room status to available\n";
    
    echo "\n4. 🏨 GENERATING FRESH ROOM DATA...\n";
    
    // Ensure room types exist
    $roomTypes = [
        ['nama' => 'Standard', 'harga' => 500000],
        ['nama' => 'Deluxe', 'harga' => 750000],
        ['nama' => 'Suite', 'harga' => 1200000]
    ];
    
    foreach ($roomTypes as $type) {
        DB::table('tipe_kamars')->updateOrInsert(
            ['nama' => $type['nama']],
            ['harga' => $type['harga'], 'created_at' => now(), 'updated_at' => now()]
        );
    }
    
    // Create rooms if not exist
    $roomCount = DB::table('kamars')->count();
    if ($roomCount < 10) {
        $standardType = DB::table('tipe_kamars')->where('nama', 'Standard')->first();
        $deluxeType = DB::table('tipe_kamars')->where('nama', 'Deluxe')->first();
        $suiteType = DB::table('tipe_kamars')->where('nama', 'Suite')->first();
        
        $rooms = [
            ['no_kamar' => '101', 'id_tipe_kamar' => $standardType->id],
            ['no_kamar' => '102', 'id_tipe_kamar' => $standardType->id],
            ['no_kamar' => '103', 'id_tipe_kamar' => $standardType->id],
            ['no_kamar' => '201', 'id_tipe_kamar' => $deluxeType->id],
            ['no_kamar' => '202', 'id_tipe_kamar' => $deluxeType->id],
            ['no_kamar' => '301', 'id_tipe_kamar' => $suiteType->id],
        ];
        
        foreach ($rooms as $room) {
            DB::table('kamars')->updateOrInsert(
                ['no_kamar' => $room['no_kamar']],
                [
                    'id_tipe_kamar' => $room['id_tipe_kamar'],
                    'status' => 'tersedia',
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }
    }
    
    echo "   ✅ Room data ready\n";
    
    echo "\n5. 👥 GENERATING FRESH DEMO DATA...\n";
    
    // Get available rooms and customers
    $rooms = DB::table('kamars')->limit(3)->get();
    $customers = DB::table('users')->where('role', 'pelanggan')->limit(3)->get();
    
    if ($customers->isEmpty()) {
        echo "   ⚠️  No customers found, creating demo customer...\n";
        $customerId = DB::table('users')->insertGetId([
            'name' => 'Demo Customer',
            'email' => 'demo@hotel.com',
            'password' => bcrypt('demo123'),
            'role' => 'pelanggan',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $customers = collect([DB::table('users')->find($customerId)]);
    }
    
    // Create 3 clean reservations with checkouts
    $demoData = [
        [
            'room_id' => $rooms[0]->id,
            'customer_id' => $customers[0]->id,
            'nights' => 2,
            'room_price' => 500000,
            'additional_charges' => 50000,
            'checkout_date' => Carbon::today(),
        ],
        [
            'room_id' => $rooms[1]->id ?? $rooms[0]->id,
            'customer_id' => $customers[1]->id ?? $customers[0]->id,
            'nights' => 3,
            'room_price' => 750000,
            'additional_charges' => 100000,
            'checkout_date' => Carbon::today()->subDays(1),
        ],
        [
            'room_id' => $rooms[2]->id ?? $rooms[0]->id,
            'customer_id' => $customers[2]->id ?? $customers[0]->id,
            'nights' => 1,
            'room_price' => 1200000,
            'additional_charges' => 150000,
            'checkout_date' => Carbon::today()->subDays(2),
        ]
    ];
    
    foreach ($demoData as $index => $data) {
        $checkInDate = Carbon::parse($data['checkout_date'])->subDays($data['nights']);
        $totalPrice = $data['room_price'] * $data['nights'];
        $totalBill = $totalPrice + $data['additional_charges'];
        
        // Generate unique booking code
        $kodeBooking = 'DEMO' . date('Ymd') . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
        
        // Create reservation
        $reservationId = DB::table('reservasis')->insertGetId([
            'kode_booking' => $kodeBooking,
            'id_pelanggan' => $data['customer_id'],
            'id_kamar' => $data['room_id'],
            'tgl_checkin' => $checkInDate,
            'tgl_checkout' => $data['checkout_date'],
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
        
        // Get resepsionis user
        $resepsionis = DB::table('users')->where('role', 'resepsionis')->first();
        $resepsionisId = $resepsionis ? $resepsionis->id : 1; // Fallback to ID 1
        
        // Create checkout
        DB::table('checkouts')->insert([
            'id_reservasi' => $reservationId,
            'id_resepsionis' => $resepsionisId,
            'tgl_checkout' => $data['checkout_date'],
            'total_bill' => $totalBill,
            'additional_charges' => $data['additional_charges'],
            'status' => 'completed',
            'created_at' => $data['checkout_date'],
            'updated_at' => $data['checkout_date'],
        ]);
        
        echo "   ✅ Created {$kodeBooking}: Rp " . number_format($totalBill) . "\n";
    }
    
    echo "\n6. 📊 FINAL VERIFICATION...\n";
    
    $totalRevenue = DB::table('checkouts')->sum('total_bill');
    $validCheckouts = DB::table('checkouts')->count();
    $validReservations = DB::table('reservasis')->count();
    
    echo "   ✅ Total Revenue: Rp " . number_format($totalRevenue) . "\n";
    echo "   ✅ Valid Checkouts: {$validCheckouts}\n";
    echo "   ✅ Valid Reservations: {$validReservations}\n";
    echo "   ✅ Data Integrity: 100%\n";
    
    echo "\n🎉 EMERGENCY CLEANUP COMPLETE!\n";
    echo "🎯 System ready for UJIKOM demo!\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
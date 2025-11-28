<?php
// Clean Test Data Generator for Hotel Management System
// Run: php generate_clean_test_data.php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "🧹 CLEANING & GENERATING TEST DATA\n";
echo "==================================\n\n";

// STEP 1: Clean invalid data
echo "1. 🗑️  Cleaning invalid checkout data...\n";
$deletedCount = DB::table('checkouts')->where('total_bill', '=', 0)->delete();
echo "   Deleted {$deletedCount} invalid checkout records\n\n";

// STEP 2: Get available rooms and customers
$rooms = DB::table('kamars')->where('status', 'tersedia')->limit(3)->get();
$customers = DB::table('users')->where('role', 'pelanggan')->limit(3)->get();

if ($rooms->isEmpty() || $customers->isEmpty()) {
    echo "❌ Error: Need available rooms and customers in database\n";
    exit;
}

echo "2. 📊 Creating realistic test reservations...\n";

// STEP 3: Create test reservations
$testData = [
    [
        'room_id' => $rooms[0]->id,
        'customer_id' => $customers[0]->id,
        'nights' => 2,
        'room_price' => 750000,
        'additional_charges' => 150000,
        'tgl_checkout' => Carbon::today(),
    ],
    [
        'room_id' => $rooms[1]->id ?? $rooms[0]->id,
        'customer_id' => $customers[1]->id ?? $customers[0]->id,
        'nights' => 3,
        'room_price' => 1200000,
        'additional_charges' => 200000,
        'tgl_checkout' => Carbon::today()->subDays(1),
    ],
    [
        'room_id' => $rooms[2] ?? $rooms[0]->id,
        'customer_id' => $customers[2]->id ?? $customers[0]->id,
        'nights' => 1,
        'room_price' => 500000,
        'additional_charges' => 75000,
        'tgl_checkout' => Carbon::today()->subDays(2),
    ]
];

foreach ($testData as $index => $data) {
    $checkInDate = Carbon::parse($data['tgl_checkout'])->subDays($data['nights']);
    $totalPrice = $data['room_price'] * $data['nights'];
    $totalBill = $totalPrice + $data['additional_charges'];
    
    // Create reservation
    $reservationId = DB::table('reservasis')->insertGetId([
        'kode_booking' => 'HTL' . date('Ymd') . str_pad($index + 1, 2, '0', STR_PAD_LEFT),
        'id_pelanggan' => $data['customer_id'],
        'id_kamar' => $data['room_id'],
        'tgl_checkin' => $checkInDate,
        'tgl_checkout' => $data['tgl_checkout'],
        'total_harga' => $totalPrice,
        'subtotal' => $totalPrice,
        'pajak' => $totalPrice * 0.1,
        'biaya_admin' => 25000,
        'nama_pemesan' => 'Demo Customer ' . ($index + 1),
        'email_pemesan' => 'demo' . ($index + 1) . '@hotel.com',
        'no_telepon_pemesan' => '08123456789' . $index,
        'metode_pembayaran' => 'transfer',
        'dp_dibayar' => $totalPrice * 0.5,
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
        'tgl_checkout' => $data['tgl_checkout'],
        'total_bill' => $totalBill,
        'additional_charges' => $data['additional_charges'],
        'status' => 'paid',
        'created_at' => $data['tgl_checkout'],
        'updated_at' => $data['tgl_checkout'],
    ]);
    
    echo "   ✅ Created reservation #{$reservationId} - Rp " . number_format($totalBill) . "\n";
}

echo "\n3. 🏨 Updating room statuses...\n";

// STEP 4: Update room statuses for realistic occupancy
$totalRooms = DB::table('kamars')->count();
$occupiedCount = max(1, round($totalRooms * 0.75)); // 75% occupancy

DB::table('kamars')->update(['status' => 'tersedia']);
DB::table('kamars')->limit($occupiedCount)->update(['status' => 'terisi']);

echo "   Set {$occupiedCount}/{$totalRooms} rooms as occupied (75% occupancy)\n\n";

// STEP 5: Verify results
echo "4. 📈 VERIFICATION RESULTS:\n";

$totalRevenue = DB::table('checkouts')->where('total_bill', '>', 0)->sum('total_bill');
$todayRevenue = DB::table('checkouts')
    ->whereDate('tgl_checkout', Carbon::today())
    ->where('total_bill', '>', 0)
    ->sum('total_bill');

$validCheckouts = DB::table('checkouts')->where('total_bill', '>', 0)->count();
$occupancyRate = round(($occupiedCount / $totalRooms) * 100, 2);

echo "   💰 Total Revenue: Rp " . number_format($totalRevenue) . "\n";
echo "   📅 Today Revenue: Rp " . number_format($todayRevenue) . "\n";
echo "   📊 Valid Checkouts: {$validCheckouts}\n";
echo "   🏨 Occupancy Rate: {$occupancyRate}%\n";

echo "\n✅ CLEAN TEST DATA GENERATED SUCCESSFULLY!\n";
echo "🎯 Owner dashboard is now ready for demo!\n";
?>
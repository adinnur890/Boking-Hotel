<?php
// Safe Test Data Generator with Common Status Values
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "🧹 SAFE TEST DATA GENERATION\n";
echo "============================\n\n";

// Clean invalid data
echo "1. 🗑️  Cleaning invalid checkout data...\n";
$deletedCount = DB::table('checkouts')->where('total_bill', '=', 0)->delete();
echo "   Deleted {$deletedCount} invalid checkout records\n\n";

// Get available rooms and customers
$rooms = DB::table('kamars')->where('status', 'tersedia')->limit(3)->get();
$customers = DB::table('users')->where('role', 'pelanggan')->limit(3)->get();

if ($rooms->isEmpty() || $customers->isEmpty()) {
    echo "❌ Error: Need available rooms and customers in database\n";
    exit;
}

echo "2. 📊 Creating safe test reservations...\n";

// Common status values to try
$statusOptions = ['paid', 'lunas', 'selesai', 'confirmed', 'aktif'];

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
        'room_id' => $rooms[2]->id ?? $rooms[0]->id,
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
    
    // Try different status values until one works
    $reservationId = null;
    foreach ($statusOptions as $status) {
        try {
            $kodeBooking = 'HTL' . date('Ymd') . str_pad($index + 1, 2, '0', STR_PAD_LEFT) . rand(10, 99);
            $reservationId = DB::table('reservasis')->insertGetId([
                'kode_booking' => $kodeBooking,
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
                'status' => $status,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            echo "   ✅ Created reservation #{$reservationId} ({$kodeBooking}) with status '{$status}'\n";
            break;
        } catch (Exception $e) {
            echo "   ⚠️  Status '{$status}' failed, trying next...\n";
            continue;
        }
    }
    
    if ($reservationId) {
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
        echo "   💰 Total Bill: Rp " . number_format($totalBill) . "\n";
    } else {
        echo "   ❌ Failed to create reservation #{$index}\n";
    }
}

echo "\n✅ SAFE TEST DATA GENERATED!\n";
?>
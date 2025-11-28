<?php
// Room Data Generator for Demo
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🏨 GENERATING ROOM DATA\n";
echo "======================\n\n";

// Check if rooms exist
$roomCount = DB::table('kamars')->count();
echo "Current rooms in database: {$roomCount}\n";

if ($roomCount > 0) {
    echo "✅ Rooms already exist, skipping generation\n";
    return;
}

echo "🔧 Creating sample room data...\n";

// Create room types first
$roomTypes = [
    ['nama' => 'Standard', 'harga' => 500000, 'deskripsi' => 'Standard room with basic amenities'],
    ['nama' => 'Deluxe', 'harga' => 750000, 'deskripsi' => 'Deluxe room with premium amenities'],
    ['nama' => 'Suite', 'harga' => 1200000, 'deskripsi' => 'Luxury suite with full amenities']
];

foreach ($roomTypes as $type) {
    DB::table('tipe_kamars')->insertOrIgnore([
        'nama' => $type['nama'],
        'harga' => $type['harga'],
        'deskripsi' => $type['deskripsi'],
        'created_at' => now(),
        'updated_at' => now()
    ]);
}

// Get room type IDs
$standardType = DB::table('tipe_kamars')->where('nama', 'Standard')->first();
$deluxeType = DB::table('tipe_kamars')->where('nama', 'Deluxe')->first();
$suiteType = DB::table('tipe_kamars')->where('nama', 'Suite')->first();

// Create rooms
$rooms = [
    // Standard rooms (101-105)
    ['no_kamar' => '101', 'id_tipe_kamar' => $standardType->id, 'status' => 'tersedia'],
    ['no_kamar' => '102', 'id_tipe_kamar' => $standardType->id, 'status' => 'tersedia'],
    ['no_kamar' => '103', 'id_tipe_kamar' => $standardType->id, 'status' => 'terisi'],
    ['no_kamar' => '104', 'id_tipe_kamar' => $standardType->id, 'status' => 'tersedia'],
    ['no_kamar' => '105', 'id_tipe_kamar' => $standardType->id, 'status' => 'terisi'],
    
    // Deluxe rooms (201-203)
    ['no_kamar' => '201', 'id_tipe_kamar' => $deluxeType->id, 'status' => 'tersedia'],
    ['no_kamar' => '202', 'id_tipe_kamar' => $deluxeType->id, 'status' => 'terisi'],
    ['no_kamar' => '203', 'id_tipe_kamar' => $deluxeType->id, 'status' => 'tersedia'],
    
    // Suite rooms (301-302)
    ['no_kamar' => '301', 'id_tipe_kamar' => $suiteType->id, 'status' => 'tersedia'],
    ['no_kamar' => '302', 'id_tipe_kamar' => $suiteType->id, 'status' => 'maintenance']
];

foreach ($rooms as $room) {
    DB::table('kamars')->insert([
        'no_kamar' => $room['no_kamar'],
        'id_tipe_kamar' => $room['id_tipe_kamar'],
        'status' => $room['status'],
        'created_at' => now(),
        'updated_at' => now()
    ]);
}

$totalCreated = count($rooms);
echo "✅ Created {$totalCreated} rooms\n";
echo "   - 5 Standard rooms (Rp 500K)\n";
echo "   - 3 Deluxe rooms (Rp 750K)\n";
echo "   - 2 Suite rooms (Rp 1.2M)\n";

// Summary
$occupiedRooms = collect($rooms)->where('status', 'terisi')->count();
$occupancyRate = round(($occupiedRooms / $totalCreated) * 100, 2);
echo "\n📊 Room Status Summary:\n";
echo "   Total: {$totalCreated} rooms\n";
echo "   Occupied: {$occupiedRooms} rooms\n";
echo "   Occupancy: {$occupancyRate}%\n";

echo "\n🎯 Room data ready for demo!\n";
?>
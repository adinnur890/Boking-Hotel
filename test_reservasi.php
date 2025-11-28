<?php
require 'bootstrap/app.php';

use Illuminate\Support\Facades\DB;
use App\Models\Reservasi;

// Test 1: Cek struktur tabel
echo "=== CEK STRUKTUR TABEL RESERVASIS ===\n";
$columns = DB::select('DESC reservasis');
foreach($columns as $col) {
    echo "- {$col->Field} ({$col->Type})\n";
}

// Test 2: Coba insert dummy data
echo "\n=== TEST INSERT RESERVASI ===\n";
try {
    $data = [
        'kode_booking' => 'BOOK' . uniqid(),
        'id_pelanggan' => 1,
        'id_kamar' => 1,
        'tgl_reservasi' => now(),
        'tgl_checkin' => '2025-11-15',
        'tgl_checkout' => '2025-11-16',
        'jumlah_tamu' => 2,
        'jumlah_dewasa' => 2,
        'jumlah_anak' => 0,
        'subtotal' => 250000,
        'pajak' => 25000,
        'total_harga' => 275000,
        'status' => 'pending',
        'permintaan_khusus' => 'Test dari script',
    ];
    
    $reservasi = Reservasi::create($data);
    echo "✅ INSERT BERHASIL! ID: {$reservasi->id}\n";
    echo "Kode Booking: {$reservasi->kode_booking}\n";
} catch (\Exception $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
}

echo "\nDone!\n";

<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\DB;
use App\Models\Reservasi;

try {
    // Check columns
    $columns = DB::getSchemaBuilder()->getColumnListing('reservasis');
    echo "Columns in reservasis table:\n";
    print_r($columns);
    
    echo "\n\nTrying to insert test data...\n";
    
    $data = [
        'kode_booking' => 'TEST' . uniqid(),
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
        'nama_pemesan' => 'Test User',
        'email_pemesan' => 'test@example.com',
        'no_telepon_pemesan' => '08123456789',
        'no_ktp' => null,
        'metode_pembayaran' => null,
        'permintaan_khusus' => 'Test request',
    ];
    
    $result = Reservasi::create($data);
    echo "SUCCESS! Created reservation ID: " . $result->id . "\n";
    
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Stack: " . $e->getTraceAsString() . "\n";
}

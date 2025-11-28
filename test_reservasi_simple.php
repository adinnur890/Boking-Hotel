<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\DB;
use App\Models\Reservasi;

echo "========== TEST RESERVASI SIMPLE ==========\n\n";

try {
    // Show columns
    $columns = DB::getSchemaBuilder()->getColumnListing('reservasis');
    echo "✅ Columns in reservasis table:\n";
    foreach ($columns as $col) {
        echo "   - $col\n";
    }
    
    echo "\n========== CREATING RESERVATION ==========\n";
    
    // HANYA FIELD YANG BENAR-BENAR ADA DI DATABASE
    $data = [
        'kode_booking' => 'BOOK' . uniqid(),
        'id_pelanggan' => 1,
        'id_kamar' => 1,
        'tgl_checkin' => '2025-11-15',
        'tgl_checkout' => '2025-11-16',
        'jumlah_tamu' => 2,
        'total_harga' => 275000,
        'status' => 'unpaid',
    ];
    
    echo "Data to insert:\n";
    foreach ($data as $key => $value) {
        echo "   $key = $value\n";
    }
    
    echo "\nInserting...\n";
    $result = Reservasi::create($data);
    
    echo "\n✅ SUCCESS! Reservation created:\n";
    echo "   ID: " . $result->id . "\n";
    echo "   Kode: " . $result->kode_booking . "\n";
    echo "   Status: " . $result->status . "\n";
    
    // Verify
    $check = Reservasi::find($result->id);
    echo "\n✅ Verified in database:\n";
    echo "   Kode: " . $check->kode_booking . "\n";
    echo "   Status: " . $check->status . "\n";
    
} catch (\Exception $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}

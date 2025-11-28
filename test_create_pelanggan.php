<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = Illuminate\Http\Request::capture()
);

use App\Models\Pelanggan;
use Illuminate\Support\Facades\DB;

echo "========== CREATE TEST PELANGGAN ==========\n\n";

try {
    // Create or find pelanggan
    $pelanggan = Pelanggan::firstOrCreate([
        'email' => 'pelanggan@example.com'
    ], [
        'nama' => 'Test User',
        'password' => bcrypt('password123'),
        'no_telp' => '08123456789',
        'alamat' => 'Jl. Test No. 123',
    ]);
    
    echo "✅ Pelanggan created/found:\n";
    echo "   ID: {$pelanggan->id}\n";
    echo "   Nama: {$pelanggan->nama}\n";
    echo "   Email: {$pelanggan->email}\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}

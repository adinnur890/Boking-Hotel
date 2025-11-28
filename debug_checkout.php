<?php
// Debug Checkout Process
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔍 CHECKOUT PROCESS DEBUG\n";
echo "=========================\n\n";

try {
    // Find the specific reservation
    $kodeBooking = 'RSV-20251125-NBPGFB';
    $reservasi = DB::table('reservasis')->where('kode_booking', $kodeBooking)->first();
    
    if (!$reservasi) {
        echo "❌ Reservasi dengan kode {$kodeBooking} tidak ditemukan\n";
        exit;
    }
    
    echo "✅ RESERVASI FOUND:\n";
    echo "   ID: {$reservasi->id}\n";
    echo "   Kode: {$reservasi->kode_booking}\n";
    echo "   Status: {$reservasi->status}\n";
    echo "   Nama: {$reservasi->nama_pemesan}\n";
    echo "   Kamar ID: {$reservasi->id_kamar}\n";
    echo "   Total: Rp " . number_format($reservasi->total_harga) . "\n";
    
    // Check room info
    $kamar = DB::table('kamars')->where('id', $reservasi->id_kamar)->first();
    if ($kamar) {
        echo "\n✅ KAMAR INFO:\n";
        echo "   No Kamar: {$kamar->no_kamar}\n";
        echo "   Status: {$kamar->status}\n";
    }
    
    // Check if already checked out
    $existingCheckout = DB::table('checkouts')->where('id_reservasi', $reservasi->id)->first();
    if ($existingCheckout) {
        echo "\n⚠️  ALREADY CHECKED OUT:\n";
        echo "   Checkout Date: {$existingCheckout->tgl_checkout}\n";
        echo "   Total Bill: Rp " . number_format($existingCheckout->total_bill) . "\n";
    } else {
        echo "\n✅ READY FOR CHECKOUT\n";
    }
    
    // Check resepsionis data
    $resepsionis = DB::table('users')->where('role', 'resepsionis')->first();
    if ($resepsionis) {
        echo "\n✅ RESEPSIONIS AVAILABLE:\n";
        echo "   ID: {$resepsionis->id}\n";
        echo "   Name: {$resepsionis->name}\n";
    } else {
        echo "\n❌ NO RESEPSIONIS FOUND\n";
    }
    
    // Test checkout process simulation
    echo "\n🧪 CHECKOUT SIMULATION:\n";
    
    if ($reservasi->status !== 'paid') {
        echo "   ❌ Cannot checkout - Status is '{$reservasi->status}', should be 'paid'\n";
    } else {
        echo "   ✅ Status check passed\n";
    }
    
    if (!$resepsionis) {
        echo "   ❌ No resepsionis available\n";
    } else {
        echo "   ✅ Resepsionis available\n";
    }
    
    if ($existingCheckout) {
        echo "   ❌ Already checked out\n";
    } else {
        echo "   ✅ Not yet checked out\n";
    }
    
    echo "\n🎯 CHECKOUT URL:\n";
    echo "   Form: /resepsionis/reservasi/{$reservasi->id}/checkout\n";
    echo "   Process: POST /resepsionis/reservasi/{$reservasi->id}/checkout\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
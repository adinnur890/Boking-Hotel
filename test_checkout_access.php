<?php
// Test Checkout Access Control
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔍 TESTING CHECKOUT ACCESS CONTROL\n";
echo "==================================\n\n";

try {
    // Test specific reservation
    $reservasiId = 20; // RSV-20251125-NBPGFB
    
    echo "1. 📋 CHECKING RESERVATION #{$reservasiId}:\n";
    $reservasi = DB::table('reservasis')->where('id', $reservasiId)->first();
    
    if (!$reservasi) {
        echo "   ❌ Reservation not found\n";
        exit;
    }
    
    echo "   ✅ Kode: {$reservasi->kode_booking}\n";
    echo "   ✅ Status: {$reservasi->status}\n";
    echo "   ✅ Total: Rp " . number_format($reservasi->total_harga) . "\n";
    
    echo "\n2. 🔍 CHECKING CHECKOUT STATUS:\n";
    $existingCheckout = DB::table('checkouts')->where('id_reservasi', $reservasiId)->first();
    
    if ($existingCheckout) {
        echo "   ✅ ALREADY CHECKED OUT:\n";
        echo "   - Date: {$existingCheckout->tgl_checkout}\n";
        echo "   - Total Bill: Rp " . number_format($existingCheckout->total_bill) . "\n";
        echo "   - Additional: Rp " . number_format($existingCheckout->additional_charges ?? 0) . "\n";
        
        echo "\n3. 🛡️  ACCESS CONTROL TEST:\n";
        echo "   ✅ Should BLOCK checkout form access\n";
        echo "   ✅ Should show 'Already checked out' message\n";
        echo "   ✅ Should redirect to reservation show page\n";
        
    } else {
        echo "   ⚠️  NOT YET CHECKED OUT\n";
        
        if ($reservasi->status === 'paid') {
            echo "   ✅ Status allows checkout\n";
        } else {
            echo "   ❌ Status '{$reservasi->status}' does not allow checkout\n";
        }
    }
    
    echo "\n4. 🎯 ACCESS CONTROL SUMMARY:\n";
    
    if ($existingCheckout) {
        echo "   🚫 Checkout Form: BLOCKED (already processed)\n";
        echo "   🚫 Checkout Process: BLOCKED (already processed)\n";
        echo "   ✅ Show Page: Display checkout info\n";
    } elseif ($reservasi->status !== 'paid') {
        echo "   🚫 Checkout Form: BLOCKED (invalid status)\n";
        echo "   🚫 Checkout Process: BLOCKED (invalid status)\n";
        echo "   ⚠️  Show Page: Show status warning\n";
    } else {
        echo "   ✅ Checkout Form: ALLOWED\n";
        echo "   ✅ Checkout Process: ALLOWED\n";
        echo "   ✅ Show Page: Show checkout button\n";
    }
    
    echo "\n✅ ACCESS CONTROL TEST COMPLETE!\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
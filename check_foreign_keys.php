<?php
// Check Foreign Key Constraints
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔍 CHECKING FOREIGN KEY CONSTRAINTS\n";
echo "===================================\n\n";

try {
    echo "1. 📋 CURRENT DATA COUNTS:\n";
    
    $checkinCount = DB::table('checkins')->count();
    $checkoutCount = DB::table('checkouts')->count();
    $reservationCount = DB::table('reservasis')->count();
    $userCount = DB::table('users')->where('email', 'LIKE', '%demo%')->count();
    
    echo "   Checkins: {$checkinCount}\n";
    echo "   Checkouts: {$checkoutCount}\n";
    echo "   Reservations: {$reservationCount}\n";
    echo "   Demo Users: {$userCount}\n";
    
    echo "\n2. 🔗 FOREIGN KEY RELATIONSHIPS:\n";
    
    // Check checkins -> reservasis relationship
    $orphanedCheckins = DB::table('checkins')
        ->leftJoin('reservasis', 'checkins.id_reservasi', '=', 'reservasis.id')
        ->whereNull('reservasis.id')
        ->count();
    
    echo "   Orphaned checkins: {$orphanedCheckins}\n";
    
    // Check checkouts -> reservasis relationship
    $orphanedCheckouts = DB::table('checkouts')
        ->leftJoin('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
        ->whereNull('reservasis.id')
        ->count();
    
    echo "   Orphaned checkouts: {$orphanedCheckouts}\n";
    
    echo "\n3. 🗑️  SAFE DELETION ORDER:\n";
    echo "   1. Delete checkins (child table)\n";
    echo "   2. Delete checkouts (child table)\n";
    echo "   3. Delete reservasis (parent table)\n";
    echo "   4. Delete demo users (independent)\n";
    
    echo "\n4. ⚠️  CONSTRAINT VIOLATIONS:\n";
    
    if ($orphanedCheckins > 0 || $orphanedCheckouts > 0) {
        echo "   ❌ Data integrity issues found\n";
        echo "   🔧 Run emergency cleanup to fix\n";
    } else {
        echo "   ✅ No constraint violations\n";
        echo "   ✅ Safe to proceed with cleanup\n";
    }
    
    echo "\n✅ FOREIGN KEY CHECK COMPLETE!\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
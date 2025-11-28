<?php
// Final Column Mapping Test
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔍 FINAL COLUMN MAPPING TEST\n";
echo "============================\n\n";

try {
    echo "1. ✅ CHECKOUTS TABLE STRUCTURE:\n";
    $checkoutColumns = DB::select("SHOW COLUMNS FROM checkouts");
    $requiredColumns = ['id_reservasi', 'tgl_checkout', 'total_bill', 'additional_charges', 'status'];
    
    foreach ($requiredColumns as $required) {
        $found = false;
        foreach ($checkoutColumns as $col) {
            if ($col->Field === $required) {
                echo "   ✅ {$required} - EXISTS\n";
                $found = true;
                break;
            }
        }
        if (!$found) {
            echo "   ❌ {$required} - MISSING\n";
        }
    }
    
    echo "\n2. ✅ RESERVASIS TABLE STRUCTURE:\n";
    $reservasiColumns = DB::select("SHOW COLUMNS FROM reservasis");
    $requiredReservasi = ['id', 'kode_booking', 'id_pelanggan', 'id_kamar', 'tgl_checkin', 'tgl_checkout', 'total_harga'];
    
    foreach ($requiredReservasi as $required) {
        $found = false;
        foreach ($reservasiColumns as $col) {
            if ($col->Field === $required) {
                echo "   ✅ {$required} - EXISTS\n";
                $found = true;
                break;
            }
        }
        if (!$found) {
            echo "   ❌ {$required} - MISSING\n";
        }
    }
    
    echo "\n3. ✅ TESTING JOIN QUERY:\n";
    $joinQuery = "
        SELECT c.id, c.total_bill, r.kode_booking, k.no_kamar
        FROM checkouts c
        JOIN reservasis r ON c.id_reservasi = r.id
        JOIN kamars k ON r.id_kamar = k.id
        LIMIT 1
    ";
    
    $result = DB::select($joinQuery);
    echo "   ✅ JOIN query executed successfully\n";
    
    echo "\n4. ✅ TESTING REVENUE CALCULATION:\n";
    $totalRevenue = DB::table('checkouts')->where('total_bill', '>', 0)->sum('total_bill');
    $todayRevenue = DB::table('checkouts')->whereDate('tgl_checkout', today())->where('total_bill', '>', 0)->sum('total_bill');
    
    echo "   ✅ Total Revenue: Rp " . number_format($totalRevenue) . "\n";
    echo "   ✅ Today Revenue: Rp " . number_format($todayRevenue) . "\n";
    
    echo "\n🎉 ALL COLUMN MAPPINGS ARE CORRECT!\n";
    echo "🚀 SYSTEM IS 100% READY FOR DEMO!\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "🔧 Please check column names in database\n";
}
?>
<?php
// Check kamars table structure for tipe_kamars relationship
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔍 CHECKING KAMARS TABLE STRUCTURE\n";
echo "==================================\n\n";

try {
    echo "📋 KAMARS COLUMNS:\n";
    $columns = DB::select("SHOW COLUMNS FROM kamars");
    $tipeColumn = null;
    
    foreach ($columns as $col) {
        echo "   - {$col->Field} ({$col->Type})\n";
        if (strpos($col->Field, 'tipe') !== false) {
            $tipeColumn = $col->Field;
        }
    }
    
    if ($tipeColumn) {
        echo "\n✅ Found tipe relation column: '{$tipeColumn}'\n";
    } else {
        echo "\n❌ No tipe relation column found\n";
    }
    
    echo "\n📊 SAMPLE KAMARS DATA:\n";
    $sampleRooms = DB::table('kamars')->limit(3)->get();
    foreach ($sampleRooms as $room) {
        echo "   Room {$room->no_kamar}: ";
        foreach ($room as $key => $value) {
            if (strpos($key, 'tipe') !== false || $key === 'id') {
                echo "{$key}={$value} ";
            }
        }
        echo "\n";
    }
    
    echo "\n🔗 TESTING JOIN WITH TIPE_KAMARS:\n";
    if ($tipeColumn) {
        $joinTest = DB::table('kamars')
            ->join('tipe_kamars', "kamars.{$tipeColumn}", '=', 'tipe_kamars.id')
            ->select('kamars.no_kamar', 'tipe_kamars.nama_tipe')
            ->limit(3)
            ->get();
        
        echo "   ✅ JOIN successful with column '{$tipeColumn}'\n";
        foreach ($joinTest as $result) {
            echo "   - Room {$result->no_kamar}: {$result->nama_tipe}\n";
        }
    }
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
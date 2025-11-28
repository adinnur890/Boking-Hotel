<?php
// Check Status Column Values
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔍 CHECKING STATUS COLUMN VALUES\n";
echo "================================\n\n";

try {
    // Check reservasis table structure
    echo "📋 RESERVASIS TABLE STATUS COLUMN:\n";
    $columns = DB::select("SHOW COLUMNS FROM reservasis WHERE Field = 'status'");
    
    if (!empty($columns)) {
        $statusColumn = $columns[0];
        echo "   Column: {$statusColumn->Field}\n";
        echo "   Type: {$statusColumn->Type}\n";
        echo "   Default: {$statusColumn->Default}\n";
        
        // Extract ENUM values if it's an ENUM
        if (strpos($statusColumn->Type, 'enum') !== false) {
            preg_match_all("/'([^']+)'/", $statusColumn->Type, $matches);
            echo "   Valid Values:\n";
            foreach ($matches[1] as $value) {
                echo "     - '{$value}'\n";
            }
        }
    }
    
    echo "\n📋 KAMARS TABLE STATUS COLUMN:\n";
    $roomColumns = DB::select("SHOW COLUMNS FROM kamars WHERE Field = 'status'");
    
    if (!empty($roomColumns)) {
        $roomStatusColumn = $roomColumns[0];
        echo "   Column: {$roomStatusColumn->Field}\n";
        echo "   Type: {$roomStatusColumn->Type}\n";
        
        if (strpos($roomStatusColumn->Type, 'enum') !== false) {
            preg_match_all("/'([^']+)'/", $roomStatusColumn->Type, $matches);
            echo "   Valid Values:\n";
            foreach ($matches[1] as $value) {
                echo "     - '{$value}'\n";
            }
        }
    }
    
    echo "\n📋 EXISTING DATA SAMPLES:\n";
    $existingReservations = DB::table('reservasis')->select('status')->distinct()->get();
    echo "   Reservasis status values in use:\n";
    foreach ($existingReservations as $res) {
        echo "     - '{$res->status}'\n";
    }
    
    $existingRooms = DB::table('kamars')->select('status')->distinct()->get();
    echo "   Kamars status values in use:\n";
    foreach ($existingRooms as $room) {
        echo "     - '{$room->status}'\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n✅ Status check complete!\n";
?>
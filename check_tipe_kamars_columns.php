<?php
// Check tipe_kamars table structure
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔍 CHECKING TIPE_KAMARS TABLE STRUCTURE\n";
echo "=======================================\n\n";

try {
    $columns = DB::select("SHOW COLUMNS FROM tipe_kamars");
    
    echo "📋 TIPE_KAMARS COLUMNS:\n";
    foreach ($columns as $col) {
        echo "   - {$col->Field} ({$col->Type})\n";
    }
    
    echo "\n📊 SAMPLE DATA:\n";
    $sampleData = DB::table('tipe_kamars')->limit(3)->get();
    foreach ($sampleData as $row) {
        echo "   ID {$row->id}: ";
        foreach ($row as $key => $value) {
            if ($key !== 'id' && $key !== 'created_at' && $key !== 'updated_at') {
                echo "{$key}='{$value}' ";
            }
        }
        echo "\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
<?php
// Quick Column Test
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔍 TESTING COLUMN NAMES\n";
echo "======================\n\n";

try {
    // Test checkouts table structure
    $columns = DB::select("SHOW COLUMNS FROM checkouts");
    echo "✅ Checkouts table columns:\n";
    foreach ($columns as $col) {
        echo "   - {$col->Field}\n";
    }
    
    echo "\n🧪 Testing tgl_checkout query...\n";
    $count = DB::table('checkouts')->whereDate('tgl_checkout', today())->count();
    echo "   Records with today's tgl_checkout: {$count}\n";
    
    echo "\n✅ ALL TESTS PASSED!\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
?>
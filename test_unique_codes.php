<?php
// Test Unique Code Generation
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🔍 TESTING UNIQUE CODE GENERATION\n";
echo "=================================\n\n";

echo "1. 📋 EXISTING BOOKING CODES:\n";
$existingCodes = DB::table('reservasis')->pluck('kode_booking');
foreach ($existingCodes as $code) {
    echo "   - {$code}\n";
}

echo "\n2. 🆕 GENERATING NEW UNIQUE CODES:\n";
for ($i = 1; $i <= 5; $i++) {
    $newCode = 'DEMO' . date('Ymd') . str_pad($i, 3, '0', STR_PAD_LEFT);
    $exists = DB::table('reservasis')->where('kode_booking', $newCode)->exists();
    echo "   - {$newCode} " . ($exists ? "❌ EXISTS" : "✅ UNIQUE") . "\n";
}

echo "\n3. 🎲 RANDOM UNIQUE CODES:\n";
for ($i = 1; $i <= 5; $i++) {
    $randomCode = 'HTL' . date('Ymd') . str_pad($i, 2, '0', STR_PAD_LEFT) . rand(10, 99);
    $exists = DB::table('reservasis')->where('kode_booking', $randomCode)->exists();
    echo "   - {$randomCode} " . ($exists ? "❌ EXISTS" : "✅ UNIQUE") . "\n";
}

echo "\n✅ UNIQUE CODE GENERATION TEST COMPLETE!\n";
?>
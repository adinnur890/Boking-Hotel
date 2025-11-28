<?php
// Check actual columns in reservasis table
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "Kolom yang ada di tabel 'reservasis':\n";
$columns = Schema::getColumnListing('reservasis');
foreach ($columns as $col) {
    echo "  - {$col}\n";
}

return 0;

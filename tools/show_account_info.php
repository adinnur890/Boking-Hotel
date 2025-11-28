<?php
// Tampilkan info users dan pelanggans untuk debug
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$email = $argv[1] ?? 'pelanggan@example.com';

echo "Checking accounts for email: {$email}\n\n";

$user = DB::table('users')->where('email', $email)->first();
$pelanggan = DB::table('pelanggans')->where('email', $email)->first();

echo "users table entry:\n";
if ($user) print_r($user);
else echo "- none\n";

echo "\npelanggans table entry:\n";
if ($pelanggan) print_r($pelanggan);
else echo "- none\n";

// show user id=1 as well
echo "\nuser id=1:\n";
$u1 = DB::table('users')->where('id', 1)->first();
if ($u1) print_r($u1); else echo "- none\n";

// show pelanggans linked to users (user_id not null)
echo "\npelanggans with user_id not null (limit 10):\n";
$linked = DB::table('pelanggans')->whereNotNull('user_id')->limit(10)->get();
foreach ($linked as $p) print_r($p);

return 0;

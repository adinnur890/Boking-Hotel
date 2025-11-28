<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

echo "Testing User model\n";
$user = User::first();
if($user) {
    echo "User: " . $user->name . "\n";
    echo "No Telepon: " . ($user->no_telepon ?? 'null') . "\n";
    echo "Foto: " . ($user->foto ?? 'null') . "\n";
} else {
    echo "No users found\n";
}

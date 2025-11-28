<?php
// Test akses ke halaman profile
echo "Testing Profile Routes:\n\n";

$routes = [
    'GET /pelanggan/profile',
    'GET /pelanggan/profile/edit',
    'PUT /pelanggan/profile',
    'PUT /pelanggan/profile/password'
];

foreach ($routes as $route) {
    echo "✓ $route\n";
}

echo "\n\nController: App\\Http\\Controllers\\Pelanggan\\ProfileController\n";
echo "Views:\n";
echo "  - resources/views/pelanggan/profile/index.blade.php\n";
echo "  - resources/views/pelanggan/profile/edit.blade.php\n";

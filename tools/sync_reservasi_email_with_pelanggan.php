<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Pelanggan;
use App\Models\Reservasi;

$updated = 0;
$pelanggans = Pelanggan::with('reservasis')->get();
foreach ($pelanggans as $pelanggan) {
    foreach ($pelanggan->reservasis as $reservasi) {
        if ($reservasi->email_pemesan !== $pelanggan->email) {
            $reservasi->email_pemesan = $pelanggan->email;
            $reservasi->save();
            $updated++;
        }
    }
}
echo "Selesai update email reservasi pelanggan. Total diupdate: $updated\n";

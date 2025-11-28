<?php
// Render a reservation Blade view and print HTML snippet for verification
// Usage: php tools/render_reservasi_view.php [reservation_id]

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\GenericUser;

$id = $argv[1] ?? null;

if ($id) {
    $row = DB::table('reservasis')->where('id', $id)->first();
} else {
    $row = DB::table('reservasis')->orderBy('id', 'desc')->first();
}

if (!$row) {
    echo "No reservation found.\n";
    exit(1);
}

// Try to instantiate the Eloquent model if available
$reservasi = null;
if (class_exists('App\\Models\\Reservasi')) {
    $reservasi = App\Models\Reservasi::with([])->find($row->id);
}

if (!$reservasi) {
    // Fallback: use the stdClass row
    $reservasi = $row;
}

// Ensure there's an authenticated user object for views that call Auth::user()
if (!Auth::check()) {
    $name = null;
    $email = null;
    if (isset($reservasi->nama_pemesan) && trim($reservasi->nama_pemesan) !== '') {
        $name = $reservasi->nama_pemesan;
    }
    if (isset($reservasi->email_pemesan) && trim($reservasi->email_pemesan) !== '') {
        $email = $reservasi->email_pemesan;
    }
    if ($name || $email) {
        $generic = new GenericUser([
            'id' => $reservasi->id_pelanggan ?? 0,
            'name' => $name ?? 'Pelanggan',
            'email' => $email ?? 'noreply@example.test',
            'role' => 'pelanggan',
        ]);
        Auth::setUser($generic);
    }
}

// Choose view name used in app
$viewName = 'pelanggan.reservasi.show';
if (!View::exists($viewName)) {
    // try alternative
    $viewName = 'pelanggan.reservasi.konfirmasi';
}

if (!View::exists($viewName)) {
    echo "View not found: pelanggan.reservasi.show or konfirmasi\n";
    exit(1);
}

$html = View::make($viewName, ['reservasi' => $reservasi])->render();

// Print a trimmed snippet around customer info
$snip = preg_replace('/\s+/', ' ', $html);
$pos = strpos($snip, 'Nama');
if ($pos === false) $pos = 0;
$snippet = substr($snip, $pos, 800);

echo "--- BEGIN RENDER SNIPPET ---\n";
echo $snippet . "\n";
echo "--- END RENDER SNIPPET ---\n";

return 0;

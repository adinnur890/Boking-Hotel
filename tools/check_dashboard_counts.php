<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
// Bootstrap the application (console kernel)
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

// Set facades
Illuminate\Support\Facades\Auth::setFacadeApplication($app);
Illuminate\Support\Facades\DB::setFacadeApplication($app);
Illuminate\Support\Facades\Schema::setFacadeApplication($app);

// Models
use App\Models\Pelanggan;
use App\Models\Reservasi;

// Login as users.id = 1 (Test User)
Auth::loginUsingId(1);
$user = Auth::user();
if (!$user) {
    echo "No logged user (Auth failed)\n";
    exit(1);
}

$pel = Pelanggan::where('email', $user->email)->first();
if (!$pel) {
    echo "No Pelanggan record found for user email: {$user->email}\n";
    exit(1);
}

$pelId = $pel->id;
$today = date('Y-m-d');

$total = Reservasi::where('id_pelanggan', $pelId)->count();
$unpaid = Reservasi::where('id_pelanggan', $pelId)->where('status','unpaid')->count();
$active = Reservasi::where('id_pelanggan', $pelId)->whereIn('status',['confirmed','checked_in'])->count();
$upcoming = Reservasi::where('id_pelanggan', $pelId)->where('status','confirmed')->where('tgl_checkin','>=',$today)->count();

echo "Pelanggan ID: $pelId\n";
echo "User ID: {$user->id}, Email: {$user->email}\n";
echo "Total Reservasi: $total\n";
echo "Menunggu Bayar (unpaid): $unpaid\n";
echo "Reservasi Aktif (confirmed/checked_in): $active\n";
echo "Check-in Mendatang (confirmed & >= today): $upcoming\n";

$latest = Reservasi::with('kamar')->where('id_pelanggan',$pelId)->orderBy('created_at','desc')->take(5)->get();
if ($latest->count() == 0) {
    echo "No recent reservations.\n";
} else {
    echo "\nLatest reservations:\n";
    foreach ($latest as $r) {
        $kamarName = $r->kamar->nama_kamar ?? 'N/A';
        echo " - ID={$r->id} | Kode={$r->kode_booking} | Kamar={$kamarName} | Checkin={$r->tgl_checkin} | Status={$r->status} | Total={$r->total_harga}\n";
    }
}

exit(0);

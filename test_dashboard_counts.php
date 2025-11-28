<?php<?php<?php
























echo "Pelanggan ID: {$pel->id}\nTotal: $total\nUnpaid: $unpaid\nUpcoming(confirm+checkin): $upcoming\n";$upcoming = Reservasi::where('id_pelanggan', $pel->id)->where('status','confirmed')->where('tgl_checkin','>=', now()->toDateString())->count();$unpaid = Reservasi::where('id_pelanggan', $pel->id)->where('status','unpaid')->count();$total = Reservasi::where('id_pelanggan', $pel->id)->count();}    exit;    echo "No pelanggan found\n";if (!$pel) {$pel = Pelanggan::where('email', Auth::user()->email)->first();Auth::loginUsingId(1);use App\Models\Reservasi;use App\Models\Pelanggan;use Illuminate\Support\Facades\Auth;);    $request = Illuminate\Http\Request::capture()$app->make(Illuminate\Contracts\Http\Kernel::class)->handle($app = require_once 'bootstrap/app.php';require 'vendor/autoload.php';























echo "Pelanggan ID: {$pel->id}\nTotal: $total\nUnpaid: $unpaid\nUpcoming(confirm+checkin): $upcoming\n";$upcoming = Reservasi::where('id_pelanggan', $pel->id)->where('status','confirmed')->where('tgl_checkin','>=', now()->toDateString())->count();$unpaid = Reservasi::where('id_pelanggan', $pel->id)->where('status','unpaid')->count();$total = Reservasi::where('id_pelanggan', $pel->id)->count();}    exit;    echo "No pelanggan found\n";if (!$pel) {$pel = Pelanggan::where('email', Auth::user()->email)->first();Auth::loginUsingId(1);use App\Models\Reservasi;use App\Models\Pelanggan;use Illuminate\Support\Facades\Auth;);    $request = Illuminate\Http\Request::capture()$app->make(Illuminate\Contracts\Http\Kernel::class)->handle($app = require_once 'bootstrap/app.php';require 'vendor/autoload.php';require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Http\Kernel::class)->handle(
    $request = Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\Auth;
use App\Models\Pelanggan;
use App\Models\Reservasi;

Auth::loginUsingId(1);
$pel = Pelanggan::where('email', Auth::user()->email)->first();

if (!$pel) {
    echo "No pelanggan found\n";
    exit;
}

$total = Reservasi::where('id_pelanggan', $pel->id)->count();
$unpaid = Reservasi::where('id_pelanggan', $pel->id)->where('status','unpaid')->count();
$upcoming = Reservasi::where('id_pelanggan', $pel->id)->where('status','confirmed')->where('tgl_checkin','>=', now()->toDateString())->count();

echo "Pelanggan ID: {$pel->id}\nTotal: $total\nUnpaid: $unpaid\nUpcoming(confirm+checkin): $upcoming\n";

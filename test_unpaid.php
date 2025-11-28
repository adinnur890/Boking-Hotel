<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Reservasi;
use Illuminate\Support\Facades\Auth;

echo "Testing unpaid reservations\n";

$user = User::where('email', 'adin@gmail.com')->first();
if ($user) {
    echo "User found: " . $user->name . "\n";
    Auth::login($user);
    $pelanggan = Pelanggan::where('email', Auth::user()->email)->first();
    if ($pelanggan) {
        echo "Pelanggan found: " . $pelanggan->nama . "\n";
        $reservasis = Reservasi::where('id_pelanggan', $pelanggan->id)
            ->where('status', 'unpaid')
            ->get();
        echo "Unpaid reservations: " . $reservasis->count() . "\n";
        foreach ($reservasis as $r) {
            echo "ID: " . $r->id . " - Kode: " . $r->kode_booking . " - Status: " . $r->status . "\n";
        }
    } else {
        echo "No pelanggan found\n";
    }
} else {
    echo "No user found\n";
}

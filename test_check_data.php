<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\DB;
use App\Models\Pelanggan;

echo "========== CHECK DATA IN DATABASE ==========\n\n";

// Check users
echo "👥 Users table:\n";
$users = DB::table('users')->select('id', 'name', 'email', 'role')->limit(5)->get();
foreach ($users as $user) {
    echo "   ID: {$user->id} | Name: {$user->name} | Email: {$user->email} | Role: {$user->role}\n";
}

echo "\n👤 Pelanggans table:\n";
$pelanggans = DB::table('pelanggans')->select('id', 'id_user', 'nama', 'email')->limit(5)->get();
if (count($pelanggans) > 0) {
    foreach ($pelanggans as $p) {
        echo "   ID: {$p->id} | ID User: {$p->id_user} | Nama: {$p->nama} | Email: {$p->email}\n";
    }
} else {
    echo "   (KOSONG - tidak ada data)\n";
}

echo "\n🛏️ Kamars table:\n";
$kamars = DB::table('kamars')->select('id', 'nomor_kamar', 'harga', 'status')->limit(5)->get();
foreach ($kamars as $k) {
    echo "   ID: {$k->id} | No: {$k->nomor_kamar} | Harga: {$k->harga} | Status: {$k->status}\n";
}

echo "\n📅 Reservasis table:\n";
$reservasis = DB::table('reservasis')->count();
echo "   Total: $reservasis record\n";
if ($reservasis > 0) {
    $latest = DB::table('reservasis')->latest('created_at')->limit(3)->get();
    foreach ($latest as $r) {
        echo "   - Kode: {$r->kode_booking} | ID Pelanggan: {$r->id_pelanggan} | Status: {$r->status}\n";
    }
}

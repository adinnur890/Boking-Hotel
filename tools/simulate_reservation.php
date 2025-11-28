<?php
// Simulasi pemesanan kamar (pilih → isi form → pesan sekarang)
// Langkah: 1) Ambil kamar, 2) Isi form, 3) Submit via controller

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\Kamar;
use App\Models\Reservasi;

echo "=== SIMULASI PEMESANAN KAMAR ===\n\n";

// 1) Cek kamar yang tersedia
$kamars = DB::table('kamars')->limit(5)->get();
if ($kamars->isEmpty()) {
    echo "ERROR: No kamars found in database.\n";
    exit(1);
}

echo "Kamar tersedia:\n";
foreach ($kamars as $k) {
    echo "  - ID={$k->id} | Nama={$k->nama_kamar} | No={$k->no_kamar} | Harga={$k->harga}\n";
}

// 2) Pilih kamar pertama
$kamar = $kamars->first();
$kamars_obj = Kamar::find($kamar->id);

echo "\nPilihan kamar: ID={$kamar->id}, Nama={$kamar->nama_kamar}\n\n";

// 3) Set auth user (user id=1)
$user = DB::table('users')->where('id', 1)->first();
if (!$user) {
    echo "ERROR: User id=1 not found.\n";
    exit(1);
}
$userModel = new \Illuminate\Auth\GenericUser([
    'id' => $user->id,
    'name' => $user->name,
    'email' => $user->email,
    'role' => 'pelanggan',
]);
Auth::setUser($userModel);

echo "Auth user: {$user->name} ({$user->email})\n\n";

// 4) Isi form data seperti di request
$formData = [
    'kamar_id' => $kamar->id,
    'nama_lengkap' => 'Test User',
    'email' => 'pelanggan@example.com',
    'no_telp' => '08123456789',
    'checkin' => '2025-11-20',
    'checkout' => '2025-11-21',
    'dewasa' => 2,
    'anak' => 0,
    'permintaan_khusus' => 'Simulasi pemesanan via CLI',
    'agree' => 'on',
];

echo "Form data yang akan dikirim:\n";
foreach ($formData as $k => $v) {
    echo "  - {$k}: {$v}\n";
}

// 5) Hitung harga
$harga = $kamars_obj->harga ?? $kamar->harga;
$ci = \Carbon\Carbon::parse($formData['checkin']);
$co = \Carbon\Carbon::parse($formData['checkout']);
$days = max(1, $co->diffInDays($ci));
$subtotal = $harga * $days;
$pajak = $subtotal * 0.1;
$total = $subtotal + $pajak;

echo "\nPerhitungan harga:\n";
echo "  - Durasi: {$days} malam\n";
echo "  - Harga per malam: Rp " . number_format($harga, 0, ',', '.') . "\n";
echo "  - Subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "\n";
echo "  - Pajak (10%): Rp " . number_format($pajak, 0, ',', '.') . "\n";
echo "  - Total: Rp " . number_format($total, 0, ',', '.') . "\n\n";

// 6) Insert reservasi ke DB (simulasi store())
echo "Menyimpan reservasi...\n";

// Cari atau buat pelanggan
$pelanggan = DB::table('pelanggans')->where('email', $formData['email'])->first();
if (!$pelanggan) {
    echo "Pelanggan tidak ditemukan, membuat baru...\n";
    $pelangganId = DB::table('pelanggans')->insertGetId([
        'user_id' => Auth::id(),
        'nama' => $formData['nama_lengkap'],
        'email' => $formData['email'],
        'no_telp' => $formData['no_telp'],
        'created_at' => now(),
        'updated_at' => now(),
    ]);
} else {
    $pelangganId = $pelanggan->id;
    echo "Pelanggan ada (id={$pelangganId})\n";
}

// Generate kode booking
$kodeBooking = 'BOOK' . strtoupper(uniqid());

// Insert reservasi
$colsToInsert = [
    'id_kamar' => $formData['kamar_id'],
    'id_pelanggan' => $pelangganId,
    'kode_booking' => $kodeBooking,
    'tgl_checkin' => $formData['checkin'],
    'tgl_checkout' => $formData['checkout'],
    'jumlah_tamu' => ($formData['dewasa'] + $formData['anak']),
    'nama_pemesan' => $formData['nama_lengkap'],
    'email_pemesan' => $formData['email'],
    'no_telepon_pemesan' => $formData['no_telp'],
    'status' => 'unpaid',
    'total_harga' => $total,
    'created_at' => now(),
    'updated_at' => now(),
];

// Add optional columns only if they exist and have values
if (Schema::hasColumn('reservasis', 'catatan_tambahan') && !empty($formData['permintaan_khusus'])) {
    $colsToInsert['catatan_tambahan'] = $formData['permintaan_khusus'];
}

$reservasiId = DB::table('reservasis')->insertGetId($colsToInsert);

echo "\n✓ Reservasi berhasil disimpan!\n";
echo "  - Reservasi ID: {$reservasiId}\n";
echo "  - Kode Booking: {$kodeBooking}\n";
echo "  - Pelanggan ID: {$pelangganId}\n";

// 7) Ambil dan tampilkan hasil
echo "\n=== HASIL RESERVASI ===\n";
$result = DB::table('reservasis')->where('id', $reservasiId)->first();
echo "Reservasi yang baru dibuat:\n";
echo "\n✓ Simulasi selesai. Data sudah tersimpan di database.\n";
echo "  Cek di browser: lihat halaman detail reservasi ini, pastikan Nama/Email/Telepon muncul.\n";

echo "  - Nama Pemesan: {$result->nama_pemesan}\n";
echo "  - Email: {$result->email_pemesan}\n";
echo "  - Telepon: {$result->no_telepon_pemesan}\n";
echo "  - Check-in: {$result->tgl_checkin}\n";
echo "  - Check-out: {$result->tgl_checkout}\n";
echo "  - Jumlah Tamu: {$result->jumlah_tamu}\n";
echo "  - Status: {$result->status}\n";
echo "  - Total: Rp " . number_format($result->total_harga, 0, ',', '.') . "\n";
if (!empty($result->catatan_tambahan)) {
    echo "  - Catatan: {$result->catatan_tambahan}\n";
}

return 0;

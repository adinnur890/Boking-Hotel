use App\Models\Reservasi;
use App\Models\Kamar;
use App\Models\Pelanggan;

$pelanggan = Pelanggan::where('email', 'pelanggan@example.com')->first();
$kamar = Kamar::first();

if (!$pelanggan || !$kamar) {
    echo "❌ Data not found\n";
} else {
    echo "Pelanggan ID: " . $pelanggan->id . "\n";
    echo "Kamar ID: " . $kamar->id . "\n\n";

    $reservasi = Reservasi::create([
        'kode_booking' => 'BOOK' . uniqid(),
        'id_pelanggan' => $pelanggan->id,
        'id_kamar' => $kamar->id,
        'tgl_checkin' => '2025-11-15',
        'tgl_checkout' => '2025-11-16',
        'jumlah_tamu' => 2,
        'total_harga' => 275000,
        'status' => 'unpaid',
    ]);

    echo "✅ SUCCESS!\n";
    echo "Reservation ID: " . $reservasi->id . "\n";
    echo "Kode: " . $reservasi->kode_booking . "\n";
}

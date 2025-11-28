<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservasi;
use App\Models\Kamar;
use App\Models\Pelanggan;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ReservasiSeeder extends Seeder
{
    public function run()
    {
        $kamars = Kamar::all();
        $pelanggans = Pelanggan::all();
        $jumlah = 50; // Jumlah data yang ingin dibuat

        for ($i = 0; $i < $jumlah; $i++) {
            $kamar = $kamars->random();
            $pelanggan = $pelanggans->random();
            $checkin = Carbon::now()->addDays(rand(0, 30));
            $checkout = (clone $checkin)->addDays(rand(1, 5));
            $malam = $checkin->diffInDays($checkout);
            $subtotal = $kamar->harga * $malam;
            $pajak = $subtotal * 0.1;
            $total = $subtotal + $pajak;

            Reservasi::create([
                'kode_booking' => 'BOOK' . strtoupper(Str::random(10)),
                'id_pelanggan' => $pelanggan->id,
                'id_kamar' => $kamar->id,
                'nama_pemesan' => $pelanggan->nama,
                'email_pemesan' => $pelanggan->email,
                'no_telepon_pemesan' => $pelanggan->no_telp,
                'no_ktp' => rand(1000000000000000, 9999999999999999),
                'permintaan_khusus' => fake()->sentence(),
                'tgl_reservasi' => Carbon::now(),
                'tgl_checkin' => $checkin,
                'tgl_checkout' => $checkout,
                'jumlah_tamu' => rand(1, 6),
                'jumlah_dewasa' => rand(1, 6),
                'jumlah_anak' => rand(0, 3),
                'subtotal' => $subtotal,
                'pajak' => $pajak,
                'biaya_admin' => 0,
                'catatan_tambahan' => fake()->sentence(),
                'status' => 'paid',
                'metode_pembayaran' => 'transfer_bank',
                'total_harga' => $total,
                'dp_dibayar' => 0,
            ]);
        }
    }
}

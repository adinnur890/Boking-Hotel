<?php

namespace Database\Seeders;

use App\Models\PermintaanKhusus;
use App\Models\Reservasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermintaanKhususSeeder extends Seeder
{
    public function run()
    {
        $reservasi = Reservasi::first();

        if ($reservasi) {
            // Gunakan kolom yang ADA di database: id_pelanggan, bukan reservasi_id
            DB::table('permintaan_khususes')->insert([
                'id_pelanggan' => $reservasi->pelanggan_id, // atau $reservasi->id
                'id_resepsionis' => 1, // Isi dengan ID resepsionis yang ada
                'deskripsi' => 'Minta tambah tempat tidur ekstra - Tambah Bed',
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('permintaan_khususes')->insert([
                'id_pelanggan' => $reservasi->pelanggan_id, // atau $reservasi->id
                'id_resepsionis' => 1,
                'deskripsi' => 'Minta check-in jam 10:00 - Early Check-in',
                'status' => 'diproses',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

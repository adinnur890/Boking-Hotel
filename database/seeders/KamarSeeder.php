<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KamarSeeder extends Seeder
{
    public function run()
    {
        // Hapus dulu jika sudah ada
        DB::table('kamars')->where('id', 1)->delete();

        // Insert dengan kolom yang sesuai
        DB::table('kamars')->insert([
            'id' => 1,
            'id_hotel' => 1,
            'no_kamar' => '101',
            'nama_kamar' => 'Deluxe Room 101',
            'tipe_kamar' => 'Deluxe',
            'harga' => 500000,
            'status' => 'tersedia',
            'deskripsi' => 'Kamar deluxe dengan view bagus',
            'kapasitas' => 2,
            'ukuran' => 45,
            'lantai' => 1,
            'view' => 'City View',
            'smoking' => false,
            'gambar' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        echo "Kamar berhasil dibuat!\n";
    }
}

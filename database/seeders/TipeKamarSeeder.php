<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipeKamarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipeKamars = [
            [
                'nama_tipe' => 'Standar',
                'deskripsi' => 'Kamar standar dengan fasilitas dasar untuk kenyamanan Anda.',
            ],
            [
                'nama_tipe' => 'Deluxe',
                'deskripsi' => 'Kamar deluxe dengan fasilitas lebih lengkap dan ruang yang lebih luas.',
            ],
            [
                'nama_tipe' => 'Premium',
                'deskripsi' => 'Kamar premium dengan fasilitas terbaik dan pemandangan yang indah.',
            ],
        ];

        foreach ($tipeKamars as $tipeKamar) {
            \App\Models\TipeKamar::create($tipeKamar);
        }
    }
}

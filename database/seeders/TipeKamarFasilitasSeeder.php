<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipeKamarFasilitasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Standar: WiFi, AC, TV, Kamar Mandi
        $standarFasilitas = [1, 2, 3, 4]; // IDs dari FasilitasSeeder

        // Deluxe: Standar + Mini Bar, Safe Deposit Box, Balcony
        $deluxeFasilitas = [1, 2, 3, 4, 5, 6, 7];

        // Premium: Deluxe + Room Service, Breakfast Included, Gym Access
        $premiumFasilitas = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

        // Assign fasilitas ke tipe kamar
        $assignments = [
            1 => $standarFasilitas,  // Standar
            2 => $deluxeFasilitas,   // Deluxe
            3 => $premiumFasilitas,  // Premium
        ];

        foreach ($assignments as $tipeKamarId => $fasilitasIds) {
            foreach ($fasilitasIds as $fasilitasId) {
                \DB::table('tipe_kamar_fasilitas')->insert([
                    'tipe_kamar_id' => $tipeKamarId,
                    'fasilitas_id' => $fasilitasId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}

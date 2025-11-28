<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FasilitasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fasilitas = [
            ['nama_fasilitas' => 'WiFi', 'ikon' => 'fas fa-wifi'],
            ['nama_fasilitas' => 'AC', 'ikon' => 'fas fa-snowflake'],
            ['nama_fasilitas' => 'TV', 'ikon' => 'fas fa-tv'],
            ['nama_fasilitas' => 'Kamar Mandi', 'ikon' => 'fas fa-shower'],
            ['nama_fasilitas' => 'Mini Bar', 'ikon' => 'fas fa-glass-martini-alt'],
            ['nama_fasilitas' => 'Safe Deposit Box', 'ikon' => 'fas fa-lock'],
            ['nama_fasilitas' => 'Balcony', 'ikon' => 'fas fa-building'],
            ['nama_fasilitas' => 'Room Service', 'ikon' => 'fas fa-concierge-bell'],
            ['nama_fasilitas' => 'Breakfast Included', 'ikon' => 'fas fa-utensils'],
            ['nama_fasilitas' => 'Gym Access', 'ikon' => 'fas fa-dumbbell'],
        ];

        foreach ($fasilitas as $item) {
            \App\Models\Fasilitas::create($item);
        }
    }
}

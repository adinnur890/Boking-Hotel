<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipeKamar;
use App\Models\Fasilitas;
use App\Models\Kamar;

class DummyHotelSeeder extends Seeder
{
    public function run()
    {
        // Buat tipe kamar
        $tipeKamar = TipeKamar::create([
            'nama_tipe' => 'Deluxe',
            'deskripsi' => 'Kamar luas dengan fasilitas modern.'
        ]);

        // Buat fasilitas
        $fasilitas1 = Fasilitas::create([
            'nama_fasilitas' => 'WiFi',
            'ikon' => 'wifi'
        ]);
        $fasilitas2 = Fasilitas::create([
            'nama_fasilitas' => 'AC',
            'ikon' => 'ac'
        ]);
        $fasilitas3 = Fasilitas::create([
            'nama_fasilitas' => 'TV',
            'ikon' => 'tv'
        ]);

        // Hubungkan fasilitas ke tipe kamar
        $tipeKamar->fasilitas()->attach([$fasilitas1->id, $fasilitas2->id, $fasilitas3->id]);

        // Buat kamar
        Kamar::create([
            'id_hotel' => 1,
            'tipe_kamar_id' => $tipeKamar->id,
            'no_kamar' => '200', // ubah agar tidak duplikat
            'nama_kamar' => 'Deluxe Room 200',
            'harga' => 1196000,
            'status' => 'tersedia',
            'deskripsi' => 'Kamar nyaman dengan pemandangan kota.',
            'kapasitas' => 2,
            'ukuran' => 30,
            'gambar' => null,
            'lantai' => 1,
            'view' => 'city',
            'smoking' => false
        ]);
    }
}

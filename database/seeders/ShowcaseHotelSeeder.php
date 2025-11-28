<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hotel;
use App\Models\TipeKamar;
use App\Models\Fasilitas;
use App\Models\Kamar;

class ShowcaseHotelSeeder extends Seeder
{
    public function run()
    {
        // Hotel 1
        $hotel1 = Hotel::create([
            'nama_hotel' => 'HARRIS Suites fX Sudirman',
            'alamat' => 'Jl. Jend. Sudirman, Pintu Satu Senayan, Jakarta Pusat, Senayan, Jakarta, Indonesia, 10270',
        ]);
        $tipe1 = TipeKamar::create([
            'nama_tipe' => 'Deluxe',
            'deskripsi' => 'Kamar modern di pusat kota Jakarta.'
        ]);
        $fasilitas1 = Fasilitas::create(['nama_fasilitas' => 'Free WiFi', 'ikon' => 'wifi']);
        $fasilitas2 = Fasilitas::create(['nama_fasilitas' => 'Breakfast', 'ikon' => 'breakfast']);
        $fasilitas3 = Fasilitas::create(['nama_fasilitas' => 'Pool', 'ikon' => 'pool']);
        $tipe1->fasilitas()->attach([$fasilitas1->id, $fasilitas2->id, $fasilitas3->id]);
        Kamar::create([
            'id_hotel' => $hotel1->id,
            'tipe_kamar_id' => $tipe1->id,
            'no_kamar' => '301',
            'nama_kamar' => 'Deluxe Room',
            'harga' => 1196000,
            'status' => 'tersedia',
            'deskripsi' => 'Kamar modern di pusat kota Jakarta, cocok untuk perjalanan bisnis & liburan keluarga!',
            'kapasitas' => 2,
            'ukuran' => 28,
            'gambar' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb',
            'lantai' => 3,
            'view' => 'city',
            'smoking' => false
        ]);

        // Hotel 2
        $hotel2 = Hotel::create([
            'nama_hotel' => 'Nirwana Beach and Resort',
            'alamat' => 'Jalan Raya Sengkidu, Candidasa, Bali, Indonesia, 80871',
        ]);
        $tipe2 = TipeKamar::create([
            'nama_tipe' => 'Villa',
            'deskripsi' => 'Resort tepi pantai terbaik Bali.'
        ]);
        $fasilitas4 = Fasilitas::create(['nama_fasilitas' => 'Villa', 'ikon' => 'villa']);
        $fasilitas5 = Fasilitas::create(['nama_fasilitas' => 'Private Pool', 'ikon' => 'private_pool']);
        $fasilitas6 = Fasilitas::create(['nama_fasilitas' => 'Butler', 'ikon' => 'butler']);
        $tipe2->fasilitas()->attach([$fasilitas4->id, $fasilitas5->id, $fasilitas6->id]);
        Kamar::create([
            'id_hotel' => $hotel2->id,
            'tipe_kamar_id' => $tipe2->id,
            'no_kamar' => '401',
            'nama_kamar' => 'Villa Beachfront',
            'harga' => 3357652,
            'status' => 'tersedia',
            'deskripsi' => 'Rasakan kemewahan dan kenyamanan di resort tepi pantai terbaik Bali!',
            'kapasitas' => 4,
            'ukuran' => 50,
            'gambar' => 'https://images.unsplash.com/photo-1464983953574-0892a716854b',
            'lantai' => 1,
            'view' => 'beach',
            'smoking' => false
        ]);

        // Hotel 3
        $hotel3 = Hotel::create([
            'nama_hotel' => 'Tonys Villas & Resort',
            'alamat' => 'Jalan Petitenget, Kerobokan, Seminyak, Bali, Indonesia, 80361',
        ]);
        $tipe3 = TipeKamar::create([
            'nama_tipe' => 'Luxury Villa',
            'deskripsi' => 'Villa eksklusif dengan private pool dan pemandangan laut.'
        ]);
        $tipe3->fasilitas()->attach([$fasilitas4->id, $fasilitas5->id, $fasilitas6->id]);
        Kamar::create([
            'id_hotel' => $hotel3->id,
            'tipe_kamar_id' => $tipe3->id,
            'no_kamar' => '501',
            'nama_kamar' => 'Luxury Villa',
            'harga' => 759166,
            'status' => 'tersedia',
            'deskripsi' => 'Nikmati villa eksklusif dengan private pool dan pemandangan laut yang memukau!',
            'kapasitas' => 2,
            'ukuran' => 40,
            'gambar' => 'https://images.unsplash.com/photo-1504347538039-9e4c0a1a6ef6',
            'lantai' => 1,
            'view' => 'pool',
            'smoking' => false
        ]);
    }
}

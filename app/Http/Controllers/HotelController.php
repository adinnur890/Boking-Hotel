<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function show($id)
    {
        // Contoh data statis, bisa diganti dengan query database
        $hotels = [
            1 => [
                'name' => 'HARRIS Suites fX Sudirman',
                'location' => 'Jakarta Pusat, Jakarta',
                'image' => 'https://pix8.agoda.net/hotelImages/254012/873075389/ce02c7b32a31419e2f0f64035440339b.jpg?ce=0&s=1024x',
                'description' => 'Hotel modern di pusat kota dengan fasilitas lengkap dan akses mudah ke berbagai destinasi.',
                'features' => ['Free WiFi', 'Breakfast', 'Pool'],
            ],
            2 => [
                'name' => 'Nirwana Beach and Resort',
                'location' => 'Candidasa, Bali',
                'image' => 'https://pix8.agoda.net/property/79361011/0/2f661b39a0bc73c61fee3dc062726450.jpeg?ce=2&s=1024x',
                'description' => 'Resort tepi pantai dengan pemandangan indah dan layanan spa terbaik.',
                'features' => ['Beach Front', 'Spa', 'Restaurant'],
            ],
            3 => [
                'name' => 'Tonys Villas & Resort',
                'location' => 'Seminyak, Bali',
                'image' => 'https://pix8.agoda.net/property/71992/421652725/0e81af6cc3bda3cf7ba48a1da235bb17.jpeg?ce=0&s=1024x',
                'description' => 'Villa mewah dengan private pool dan layanan butler di kawasan Seminyak.',
                'features' => ['Villa', 'Private Pool', 'Butler'],
            ],
        ];
        $hotel = $hotels[$id] ?? null;
        if (!$hotel) {
            abort(404);
        }
        return view('hotel.detail', compact('hotel'));
    }
}

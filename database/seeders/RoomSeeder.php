<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run()
    {
        $types = ['Standard', 'Deluxe', 'Suite'];
        $statuses = ['Available', 'Occupied', 'Cleaning', 'Maintenance'];
        for ($i = 1; $i <= 40; $i++) {
            Room::create([
                'room_number' => 100 + $i,
                'room_type' => $types[$i % 3],
                'status' => $statuses[$i % 4],
                'price' => rand(300000, 1200000),
                'amenities' => 'WiFi, TV, AC',
                'description' => 'Kamar nyaman dan bersih.'
            ]);
        }
    }
}

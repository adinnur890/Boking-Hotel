<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Disable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=0');
        // Truncate child tables first
        \DB::table('checkins')->truncate();
        \DB::table('checkouts')->truncate();
        \DB::table('reservasis')->truncate();
        \DB::table('pembayarans')->truncate();
        \DB::table('pelanggans')->truncate();
        \DB::table('kamars')->truncate();
        \DB::table('hotels')->truncate();
        \DB::table('users')->truncate();
        // Enable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // User sample data (unique email, avoid duplicate)
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => bcrypt('password'), 'role' => 'admin']
        );
        User::firstOrCreate(
            ['email' => 'receptionist@example.com'],
            ['name' => 'Receptionist', 'password' => bcrypt('password'), 'role' => 'receptionist']
        );
        User::firstOrCreate(
            ['email' => 'owner@example.com'],
            ['name' => 'Owner', 'password' => bcrypt('password'), 'role' => 'owner']
        );

        // Create test user with password
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'pelanggan@example.com',
            'password' => bcrypt('password'),
            'role' => 'pelanggan',
        ]);

        // Create hotel
        $hotel = \App\Models\Hotel::create([
            'nama_hotel' => 'Hotel Grand Plaza',
            'alamat' => 'Jl. Sudirman No. 123, Jakarta',
            'telepon' => '021-12345678',
            'deskripsi' => 'Hotel bintang 5 dengan fasilitas lengkap',
        ]);

        // Run seeders untuk tipe kamar dan fasilitas
        $this->call([
            TipeKamarSeeder::class,
            FasilitasSeeder::class,
            TipeKamarFasilitasSeeder::class,
        ]);

        // Create kamars dengan tipe_kamar_id
        \App\Models\Kamar::create([
            'id_hotel' => $hotel->id,
            'tipe_kamar_id' => 1, // Standar
            'no_kamar' => '101',
            'nama_kamar' => 'Standard Room 101',
            'harga' => 250000,
            'status' => 'tersedia',
            'deskripsi' => 'Kamar standar dengan 1 tempat tidur',
            'kapasitas' => 2,
            'ukuran' => 32,
            'lantai' => 1,
            'view' => 'Garden View',
            'smoking' => false,
        ]);

        \App\Models\Kamar::create([
            'id_hotel' => $hotel->id,
            'tipe_kamar_id' => 2, // Deluxe
            'no_kamar' => '102',
            'nama_kamar' => 'Deluxe Room 102',
            'harga' => 350000,
            'status' => 'tersedia',
            'deskripsi' => 'Kamar deluxe dengan 1 tempat tidur king size',
            'kapasitas' => 2,
            'ukuran' => 45,
            'lantai' => 1,
            'view' => 'City View',
            'smoking' => false,
        ]);

        \App\Models\Kamar::create([
            'id_hotel' => $hotel->id,
            'tipe_kamar_id' => 3, // Premium
            'no_kamar' => '201',
            'nama_kamar' => 'Premium Suite 201',
            'harga' => 500000,
            'status' => 'tersedia',
            'deskripsi' => 'Kamar premium dengan 2 tempat tidur dan jacuzzi',
            'kapasitas' => 4,
            'ukuran' => 65,
            'lantai' => 2,
            'view' => 'Ocean View',
            'smoking' => true,
        ]);
    }
}

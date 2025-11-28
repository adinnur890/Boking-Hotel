<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CheckoutSeeder extends Seeder
{
    public function run()
    {
        // Get first resepsionis
        $resepsionis = DB::table('resepsionis')->first();
        
        if (!$resepsionis) {
            echo "No resepsionis found. Creating one...\n";
            $resepsionis_id = DB::table('resepsionis')->insertGetId([
                'nama' => 'Resepsionis Test',
                'email' => 'resepsionis@test.com',
                'password' => bcrypt('password'),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        } else {
            $resepsionis_id = $resepsionis->id;
        }
        
        // Get paid reservations
        $reservasis = DB::table('reservasis')
            ->where('status', 'paid')
            ->limit(3)
            ->get();
        
        foreach ($reservasis as $reservasi) {
            // Check if checkout already exists
            $exists = DB::table('checkouts')
                ->where('id_reservasi', $reservasi->id)
                ->exists();
            
            if (!$exists) {
                DB::table('checkouts')->insert([
                    'id_reservasi' => $reservasi->id,
                    'id_resepsionis' => $resepsionis_id,
                    'tgl_checkout' => now()->toDateString(),
                    'jam_checkout' => now()->toTimeString(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                
                echo "Created checkout for reservation ID: {$reservasi->id}\n";
            }
        }
        
        echo "Checkout seeder completed!\n";
    }
}

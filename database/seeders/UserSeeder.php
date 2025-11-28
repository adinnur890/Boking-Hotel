<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'name' => 'Admin Augusta',
                'email' => 'admin@augusta.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'no_telepon' => '081234567890',
            ],
            [
                'name' => 'Resepsionis Augusta',
                'email' => 'resepsionis@augusta.com',
                'password' => Hash::make('resepsionis123'),
                'role' => 'resepsionis',
                'no_telepon' => '081234567891',
            ],
            [
                'name' => 'Owner Augusta',
                'email' => 'owner@augusta.com',
                'password' => Hash::make('owner123'),
                'role' => 'owner',
                'no_telepon' => '081234567892',
            ],
            [
                'name' => 'Pelanggan Augusta',
                'email' => 'pelanggan@augusta.com',
                'password' => Hash::make('pelanggan123'),
                'role' => 'pelanggan',
                'no_telepon' => '081234567893',
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }

        $this->command->info('✅ User seeder berhasil! Semua role sudah dibuat.');
        $this->command->info('📋 Login credentials:');
        $this->command->info('   Admin: admin@augusta.com / admin123');
        $this->command->info('   Resepsionis: resepsionis@augusta.com / resepsionis123');
        $this->command->info('   Owner: owner@augusta.com / owner123');
        $this->command->info('   Pelanggan: pelanggan@augusta.com / pelanggan123');
    }
}

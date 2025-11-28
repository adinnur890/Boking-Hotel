<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Pelanggan;

class SyncPelangganUsers extends Command
{
    protected $signature = 'sync:pelanggans';
    protected $description = 'Sync pelanggans.user_id with users table by matching email; create missing pelanggans for users with role pelanggan';

    public function handle()
    {
        $this->info('Starting sync...');

        $users = User::where('role', 'pelanggan')->get();
        $countUpdated = 0;
        $countCreated = 0;

        foreach ($users as $user) {
            $pel = Pelanggan::where('email', $user->email)->first();
            if ($pel) {
                if ($pel->user_id !== $user->id) {
                    $pel->user_id = $user->id;
                    $pel->save();
                    $countUpdated++;
                }
            } else {
                Pelanggan::create([
                    'nama' => $user->name ?? 'Pelanggan',
                    'email' => $user->email,
                    'password' => bcrypt(uniqid()),
                    'no_telp' => null,
                    'alamat' => null,
                    'user_id' => $user->id,
                ]);
                $countCreated++;
            }
        }

        $this->info("Sync complete. Updated={$countUpdated}, Created={$countCreated}");
        return 0;
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Reservasi;
use App\Models\Pembayaran;

class DeleteReservasiWithPembayaran extends Command
{
    protected $signature = 'reservasi:delete {id} {--reset}';
    protected $description = 'Hapus reservasi beserta pembayaran yang terkait dan reset auto increment';

    public function handle()
    {
        if ($this->option('reset')) {
            DB::statement('ALTER TABLE reservasis AUTO_INCREMENT = 1');
            DB::statement('ALTER TABLE pembayarans AUTO_INCREMENT = 1');
            if (class_exists('App\\Models\\Checkout')) {
                DB::statement('ALTER TABLE checkouts AUTO_INCREMENT = 1');
            }
            $this->info('Auto increment semua tabel sudah direset ke 1.');
            return;
        }
        $id = $this->argument('id');
        if ($id === 'all') {
            // Hapus tabel yang punya foreign key ke reservasi
            if (class_exists('App\\Models\\Checkout')) {
                \App\Models\Checkout::query()->delete();
            }
            Pembayaran::query()->delete();
            Reservasi::query()->delete();
            $this->info("Semua reservasi, pembayaran, dan checkout berhasil dihapus.");
        } else {
            if (class_exists('App\\Models\\Checkout')) {
                \App\Models\Checkout::where('id_reservasi', $id)->delete();
            }
            Pembayaran::where('id_reservasi', $id)->delete();
            Reservasi::where('id', $id)->delete();
            $this->info("Reservasi dan pembayaran dengan id $id berhasil dihapus.");
        }
    }
}

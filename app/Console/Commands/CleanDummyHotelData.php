<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Kamar;
use App\Models\TipeKamar;
use App\Models\Fasilitas;
use Illuminate\Support\Facades\DB;

class CleanDummyHotelData extends Command
{
    protected $signature = 'hotel:clean-dummy';
    protected $description = 'Hapus semua data dummy hotel, kamar, tipe kamar, fasilitas, dan relasi.';

    public function handle()
    {
        DB::table('pembayarans')->delete();
        DB::table('checkouts')->delete();
        DB::table('reservasis')->delete();
        DB::table('tipe_kamar_fasilitas')->delete();
        Kamar::query()->delete();
        TipeKamar::query()->delete();
        Fasilitas::query()->delete();
        $this->info('Semua data dummy hotel, kamar, tipe kamar, fasilitas, relasi, reservasi, checkouts, dan pembayarans sudah dihapus!');
    }
}

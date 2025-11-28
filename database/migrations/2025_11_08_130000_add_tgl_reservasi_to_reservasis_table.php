<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            // CEK DULU - JIKA SUDAH ADA, JANGAN BUAT LAGI
            if (!Schema::hasColumn('reservasis', 'tgl_reservasi')) {
                $table->date('tgl_reservasi')->nullable()->after('id_kamar');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            // CEK DULU - JIKA ADA, BARU DROP
            if (Schema::hasColumn('reservasis', 'tgl_reservasi')) {
                $table->dropColumn('tgl_reservasi');
            }
        });
    }
};

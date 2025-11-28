<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('checkouts', function (Blueprint $table) {
            if (!Schema::hasColumn('checkouts', 'id_reservasi')) {
                $table->foreignId('id_reservasi')->after('id')->constrained('reservasis')->onDelete('restrict');
            }
            if (!Schema::hasColumn('checkouts', 'id_resepsionis')) {
                $table->foreignId('id_resepsionis')->after('id_reservasi')->constrained('resepsionis')->onDelete('restrict');
            }
            if (!Schema::hasColumn('checkouts', 'tgl_checkout')) {
                $table->date('tgl_checkout')->after('id_resepsionis');
            }
            if (!Schema::hasColumn('checkouts', 'jam_checkout')) {
                $table->time('jam_checkout')->nullable()->after('tgl_checkout');
            }
        });
    }

    public function down(): void
    {
        Schema::table('checkouts', function (Blueprint $table) {
            $table->dropForeign(['id_reservasi']);
            $table->dropForeign(['id_resepsionis']);
            $table->dropColumn(['id_reservasi', 'id_resepsionis', 'tgl_checkout', 'jam_checkout']);
        });
    }
};

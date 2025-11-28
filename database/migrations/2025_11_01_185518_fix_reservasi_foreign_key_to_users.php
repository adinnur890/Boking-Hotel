<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('reservasis', function (Blueprint $table) {
            // Hapus foreign key lama (ke users)
            $table->dropForeign(['id_pelanggan']);
            // ✅ BUAT FOREIGN KEY BARU KE TABLE PELANGGANS (YANG BENAR)
            $table->foreign('id_pelanggan')->references('id')->on('pelanggans')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->dropForeign(['id_pelanggan']);
            // Kembalikan ke users (jika perlu rollback)
            $table->foreign('id_pelanggan')->references('id')->on('users')->onDelete('restrict');
        });
    }
};

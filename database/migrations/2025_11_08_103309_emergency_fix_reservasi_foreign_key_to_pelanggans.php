<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('reservasis', function (Blueprint $table) {
            // ✅ DROP FOREIGN KEY YANG SALAH (ke users)
            $table->dropForeign(['id_pelanggan']);

            // ✅ BUAT FOREIGN KEY YANG BENAR (ke pelanggans)
            $table->foreign('id_pelanggan')
                  ->references('id')
                  ->on('pelanggans')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('reservasis', function (Blueprint $table) {
            // Rollback: kembalikan ke users
            $table->dropForeign(['id_pelanggan']);
            $table->foreign('id_pelanggan')
                  ->references('id')
                  ->on('users')
                  ->onDelete('restrict');
        });
    }
};

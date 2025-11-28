<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMetodePembayaranToReservasis extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('reservasis')) {
            return;
        }

        if (!Schema::hasColumn('reservasis', 'metode_pembayaran')) {
            Schema::table('reservasis', function (Blueprint $table) {
                $table->string('metode_pembayaran')->nullable()->after('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('reservasis') && Schema::hasColumn('reservasis', 'metode_pembayaran')) {
                Schema::table('reservasis', function (Blueprint $table) {
                    $table->dropColumn('metode_pembayaran');
                });
        }
    }
}

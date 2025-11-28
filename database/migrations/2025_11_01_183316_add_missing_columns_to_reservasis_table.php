<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('reservasis', function (Blueprint $table) {
        // TAMBAH KOLOM YANG MISSING
        $table->integer('jumlah_tamu')->default(0)->after('tgl_checkout');
        $table->integer('jumlah_dewasa')->default(0)->after('jumlah_tamu');
        $table->integer('jumlah_anak')->default(0)->after('jumlah_dewasa');
        $table->decimal('subtotal', 15, 2)->default(0)->after('jumlah_anak');
        $table->decimal('pajak', 15, 2)->default(0)->after('subtotal');
        $table->decimal('biaya_admin', 15, 2)->default(0)->after('pajak');
        $table->text('catatan_tambahan')->nullable()->after('biaya_admin'); // ✅ TAMBAH INI

        // UPDATE KOLOM YANG SUDAH ADA
        $table->decimal('total_harga', 15, 2)->default(0)->change();
    });
}

public function down()
{
    Schema::table('reservasis', function (Blueprint $table) {
        $table->dropColumn([
            'jumlah_tamu',
            'jumlah_dewasa',
            'jumlah_anak',
            'subtotal',
            'pajak',
            'biaya_admin',
            'catatan_tambahan'
        ]);
    });
}
};

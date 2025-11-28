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
            // Tambah field yang mungkin belum ada
            if (!Schema::hasColumn('reservasis', 'tgl_reservasi')) {
                $table->date('tgl_reservasi')->nullable()->after('id_kamar');
            }
            if (!Schema::hasColumn('reservasis', 'jumlah_dewasa')) {
                $table->integer('jumlah_dewasa')->default(0)->after('jumlah_tamu');
            }
            if (!Schema::hasColumn('reservasis', 'jumlah_anak')) {
                $table->integer('jumlah_anak')->default(0)->after('jumlah_dewasa');
            }
            if (!Schema::hasColumn('reservasis', 'subtotal')) {
                $table->decimal('subtotal', 15, 2)->default(0)->after('total_harga');
            }
            if (!Schema::hasColumn('reservasis', 'pajak')) {
                $table->decimal('pajak', 15, 2)->default(0)->after('subtotal');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->dropColumn([
                'tgl_reservasi',
                'jumlah_dewasa',
                'jumlah_anak',
                'subtotal',
                'pajak'
            ]);
        });
    }
};

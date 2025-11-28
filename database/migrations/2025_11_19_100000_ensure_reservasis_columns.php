<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            if (!Schema::hasColumn('reservasis', 'tgl_reservasi')) {
                $table->dateTime('tgl_reservasi')->nullable()->after('id_kamar');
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
            if (!Schema::hasColumn('reservasis', 'nama_pemesan')) {
                $table->string('nama_pemesan')->nullable()->after('status');
            }
            if (!Schema::hasColumn('reservasis', 'email_pemesan')) {
                $table->string('email_pemesan')->nullable()->after('nama_pemesan');
            }
            if (!Schema::hasColumn('reservasis', 'no_telepon_pemesan')) {
                $table->string('no_telepon_pemesan')->nullable()->after('email_pemesan');
            }
            if (!Schema::hasColumn('reservasis', 'no_ktp')) {
                $table->string('no_ktp')->nullable()->after('no_telepon_pemesan');
            }
            if (!Schema::hasColumn('reservasis', 'permintaan_khusus')) {
                $table->text('permintaan_khusus')->nullable()->after('no_ktp');
            }
            if (!Schema::hasColumn('reservasis', 'catatan_tambahan')) {
                $table->text('catatan_tambahan')->nullable()->after('permintaan_khusus');
            }
        });

        // Try to alter existing tgl_reservasi to allow NULL and default current timestamp where supported
        try {
            DB::statement("ALTER TABLE `reservasis` MODIFY `tgl_reservasi` DATETIME NULL DEFAULT CURRENT_TIMESTAMP");
        } catch (\Throwable $e) {
            // Some MySQL versions or DB drivers may not support changing default like this; ignore if it fails
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $columns = [
                'tgl_reservasi', 'jumlah_dewasa', 'jumlah_anak', 'subtotal', 'pajak',
                'nama_pemesan', 'email_pemesan', 'no_telepon_pemesan', 'no_ktp',
                'permintaan_khusus', 'catatan_tambahan'
            ];
            foreach ($columns as $col) {
                $table->dropColumn($col);
            }
        });
    }
};

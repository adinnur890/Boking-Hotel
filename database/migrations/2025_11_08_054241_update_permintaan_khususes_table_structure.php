<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('permintaan_khususes', function (Blueprint $table) {
            // RESERVASI_ID SUDAH ADA DI TABLE - JANGAN BUAT LAGI
            // ID_PELANGGAN TIDAK ADA DI TABLE - JANGAN RENAME

            // ID_RESEPSIONIS SUDAH ADA - JANGAN DROP (COMMENT/REMOVE LINE INI)
            // $table->dropColumn('id_resepsionis');

            // TAMBAH KOLOM BARU JIKA BELUM ADA
            if (!Schema::hasColumn('permintaan_khususes', 'jenis_permintaan')) {
                $table->string('jenis_permintaan')->default('Umum');
            }

            // UBAH TIPE DATA deskripsi JIKA ADA (SUDAH ADA)
            if (Schema::hasColumn('permintaan_khususes', 'deskripsi')) {
                $table->text('deskripsi')->change();
            }
        });
    }

    public function down()
    {
        Schema::table('permintaan_khususes', function (Blueprint $table) {
            // DROP JIKA ADA
            if (Schema::hasColumn('permintaan_khususes', 'jenis_permintaan')) {
                $table->dropColumn('jenis_permintaan');
            }

            // KEMBALIKAN TIPE DATA deskripsi ke string
            if (Schema::hasColumn('permintaan_khususes', 'deskripsi')) {
                $table->string('deskripsi')->change();
            }
        });
    }
};

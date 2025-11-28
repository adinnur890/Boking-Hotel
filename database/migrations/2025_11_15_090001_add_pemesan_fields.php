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
            if (!Schema::hasColumn('reservasis', 'nama_pemesan')) {
                $table->string('nama_pemesan')->nullable()->after('id_kamar');
            }
            if (!Schema::hasColumn('reservasis', 'email_pemesan')) {
                $table->string('email_pemesan')->nullable()->after('nama_pemesan');
            }
            if (!Schema::hasColumn('reservasis', 'no_telepon_pemesan')) {
                $table->string('no_telepon_pemesan')->nullable()->after('email_pemesan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            if (Schema::hasColumn('reservasis', 'nama_pemesan')) {
                $table->dropColumn('nama_pemesan');
            }
            if (Schema::hasColumn('reservasis', 'email_pemesan')) {
                $table->dropColumn('email_pemesan');
            }
            if (Schema::hasColumn('reservasis', 'no_telepon_pemesan')) {
                $table->dropColumn('no_telepon_pemesan');
            }
        });
    }
};

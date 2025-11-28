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
        Schema::table('kamars', function (Blueprint $table) {
            // Pastikan tidak ada data NULL sebelum mengubah menjadi NOT NULL
            DB::table('kamars')->whereNull('tipe_kamar')->update(['tipe_kamar' => 'Standar']);
            $table->string('tipe_kamar')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kamars', function (Blueprint $table) {
            // Pastikan tidak ada data NULL sebelum mengubah menjadi NOT NULL
            DB::table('kamars')->whereNull('tipe_kamar')->update(['tipe_kamar' => 'Standar']);
            $table->string('tipe_kamar')->change();
        });
    }
};

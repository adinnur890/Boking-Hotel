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
        Schema::table('kamars', function (Blueprint $table) {
            $table->string('nama_kamar')->after('no_kamar')->nullable();
            $table->integer('kapasitas')->default(2)->after('deskripsi');
            $table->integer('ukuran')->default(32)->after('kapasitas');
            $table->integer('lantai')->default(1)->after('ukuran');
            $table->string('view')->nullable()->after('lantai');
            $table->boolean('smoking')->default(false)->after('view');
            $table->string('gambar')->nullable()->after('smoking');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kamars', function (Blueprint $table) {
            $table->dropColumn(['nama_kamar', 'kapasitas', 'ukuran', 'lantai', 'view', 'smoking', 'gambar']);
        });
    }
};

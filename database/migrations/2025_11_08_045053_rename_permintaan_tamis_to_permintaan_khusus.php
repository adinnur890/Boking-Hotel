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
        Schema::rename('permintaan_tamis', 'permintaan_khususes');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('permintaan_khususes', 'permintaan_tamis');
    }
};

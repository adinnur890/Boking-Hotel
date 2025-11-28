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
        Schema::table('checkins', function (Blueprint $table) {
            // Drop existing foreign key
            $table->dropForeign(['id_resepsionis']);
            // Change the column to reference users table
            $table->foreignId('id_resepsionis')->change()->constrained('users')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('checkins', function (Blueprint $table) {
            // Drop foreign key to users
            $table->dropForeign(['id_resepsionis']);
            // Change back to resepsionis table
            $table->foreignId('id_resepsionis')->change()->constrained('resepsionis')->onDelete('restrict');
        });
    }
};

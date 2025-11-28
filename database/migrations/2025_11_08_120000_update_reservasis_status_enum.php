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
            $table->enum('status', ['unpaid', 'paid', 'batal', 'checked_in', 'checked_out'])->default('unpaid')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Pastikan tidak ada data cancelled sebelum rollback ENUM
        DB::table('reservasis')->where('status', 'cancelled')->update(['status' => 'batal']);
        Schema::table('reservasis', function (Blueprint $table) {
            $table->enum('status', ['unpaid', 'paid', 'batal'])->default('unpaid')->change();
        });
    }
};

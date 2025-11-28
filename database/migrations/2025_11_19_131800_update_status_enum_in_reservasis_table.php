<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->enum('status', ['unpaid', 'paid', 'batal', 'cancelled'])->default('unpaid')->change();
        });
    }

    public function down(): void {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->enum('status', ['unpaid', 'paid', 'batal', 'cancelled'])->default('unpaid')->change();
        });
    }
};

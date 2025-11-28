<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('checkouts', function (Blueprint $table) {
            $table->decimal('total_bill', 10, 2)->default(0)->after('jam_checkout');
            $table->decimal('additional_charges', 10, 2)->default(0)->after('total_bill');
            $table->text('damage_notes')->nullable()->after('additional_charges');
        });
    }

    public function down(): void
    {
        Schema::table('checkouts', function (Blueprint $table) {
            $table->dropColumn(['total_bill', 'additional_charges', 'damage_notes']);
        });
    }
};

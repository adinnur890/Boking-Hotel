<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('kamars', function (Blueprint $table) {
            $table->string('status', 20)->default('Tersedia')->change();
        });
    }

    public function down()
    {
        Schema::table('kamars', function (Blueprint $table) {
            $table->string('status', 10)->default('Tersedia')->change(); // or previous type/length
        });
    }
};

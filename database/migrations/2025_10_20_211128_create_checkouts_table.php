<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('checkouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_reservasi')->constrained('reservasis')->onDelete('restrict');
            $table->foreignId('id_resepsionis')->constrained('resepsionis')->onDelete('restrict');
            $table->date('tgl_checkout');
            $table->time('jam_checkout')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('checkouts');
    }
};
?>

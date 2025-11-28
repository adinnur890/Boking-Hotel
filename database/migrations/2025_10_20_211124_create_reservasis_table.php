<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pelanggan')->constrained('users')->onDelete('restrict'); // ✅ UBAH DI SINI
            $table->foreignId('id_kamar')->constrained('kamars')->onDelete('restrict');
            $table->date('tgl_reservasi');
            $table->date('tgl_checkin');
            $table->date('tgl_checkout');
            $table->enum('status', ['unpaid', 'paid', 'batal'])->default('unpaid');
            $table->decimal('total_harga', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('reservasis');
    }
};

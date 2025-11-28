<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_reservasi')->constrained('reservasis')->onDelete('restrict');
            $table->decimal('jumlah', 10, 2);
            $table->string('metode_pembayaran')->nullable();
            $table->enum('status', ['berhasil', 'gagal', 'pending'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('pembayarans');
    }
};
?>

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('laporan_keuangans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_owner')->constrained('owners')->onDelete('restrict');
            $table->string('periode'); // 2024-01
            $table->decimal('total_pendapatan', 15, 2)->default(0);
            $table->decimal('total_pengeluaran', 15, 2)->default(0);
            $table->decimal('keuntungan_bersih', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('laporan_keuangans');
    }
};

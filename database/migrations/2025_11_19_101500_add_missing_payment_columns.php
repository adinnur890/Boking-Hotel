<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            // Add columns only if they do not exist to be safe on existing installs
            if (!Schema::hasColumn('pembayarans', 'jumlah_bayar')) {
                $table->decimal('jumlah_bayar', 10, 2)->nullable()->after('jumlah');
            }
            if (!Schema::hasColumn('pembayarans', 'status_pembayaran')) {
                $table->string('status_pembayaran')->nullable()->after('status');
            }
            if (!Schema::hasColumn('pembayarans', 'tgl_pembayaran')) {
                $table->timestamp('tgl_pembayaran')->nullable()->after('status_pembayaran');
            }
            if (!Schema::hasColumn('pembayarans', 'bukti_pembayaran')) {
                $table->string('bukti_pembayaran')->nullable()->after('tgl_pembayaran');
            }
            if (!Schema::hasColumn('pembayarans', 'nama_pengirim')) {
                $table->string('nama_pengirim')->nullable()->after('bukti_pembayaran');
            }
            if (!Schema::hasColumn('pembayarans', 'bank_pengirim')) {
                $table->string('bank_pengirim')->nullable()->after('nama_pengirim');
            }
            if (!Schema::hasColumn('pembayarans', 'nomor_rekening')) {
                $table->string('nomor_rekening')->nullable()->after('bank_pengirim');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropColumn([
                'nomor_rekening',
                'bank_pengirim',
                'nama_pengirim',
                'bukti_pembayaran',
                'tgl_pembayaran',
                'status_pembayaran',
                'jumlah_bayar'
            ]);
        });
    }
};

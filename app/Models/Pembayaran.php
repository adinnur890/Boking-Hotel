<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';

    // ✅ PERBAIKAN: Sesuaikan dengan kolom tabel yang ada
    protected $fillable = [
        'id_reservasi',
        'metode_pembayaran',
        'jumlah',
        'jumlah_bayar',
        'status',
        'status_pembayaran',
        'tgl_pembayaran',
        'bukti_pembayaran',
        'nama_pengirim',
        'bank_pengirim',
        'nomor_rekening',
    ];

    protected $casts = [
        'tgl_pembayaran' => 'datetime',
    ];

    /**
     * Relasi: Satu pembayaran milik satu reservasi
     */
    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi');
    }
}

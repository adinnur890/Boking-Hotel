<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanKhusus extends Model
{
    protected $table = 'permintaan_khususes';

    protected $fillable = [
        'id_pelanggan',
        'id_resepsionis',
        'deskripsi',
        'status'
    ];

    // Accessor untuk jenis_permintaan (extract dari deskripsi)
    public function getJenisPermintaanAttribute()
    {
        // Extract kata pertama dari deskripsi sebagai jenis permintaan
        $words = explode(' ', $this->deskripsi);
        return $words[0] ?? 'Umum';
    }

    // Relationship dengan Pelanggan - PASTIKAN NAMA MODEL & KOLOM BENAR
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id');
    }

    // Relationship dengan Resepsionis - PASTIKAN NAMA MODEL & KOLOM BENAR
    public function resepsionis()
    {
        return $this->belongsTo(Resepsionis::class, 'id_resepsionis', 'id');
    }
}

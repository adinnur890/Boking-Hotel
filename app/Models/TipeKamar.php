<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipeKamar extends Model
{
    use HasFactory;

    protected $table = 'tipe_kamars';

    protected $fillable = [
        'nama_tipe',
        'deskripsi',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /* ============================
       🔗 RELASI MODEL
    ============================ */

    // Relasi ke Kamar
    public function kamars()
    {
        return $this->hasMany(Kamar::class, 'tipe_kamar_id');
    }

    // Relasi many-to-many ke Fasilitas melalui pivot table
    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'tipe_kamar_fasilitas', 'tipe_kamar_id', 'fasilitas_id');
    }

    /* ============================
       🔧 ACCESSORS & MUTATORS
    ============================ */

    // Accessor untuk nama tipe dengan format
    public function getNamaTipeFormattedAttribute()
    {
        return ucwords(strtolower($this->nama_tipe));
    }
}

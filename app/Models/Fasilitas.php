<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    use HasFactory;

    protected $table = 'fasilitas';

    protected $fillable = [
        'nama_fasilitas',
        'ikon',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /* ============================
       🔗 RELASI MODEL
    ============================ */

    // Relasi many-to-many ke TipeKamar melalui pivot table
    public function tipeKamars()
    {
        return $this->belongsToMany(TipeKamar::class, 'tipe_kamar_fasilitas', 'fasilitas_id', 'tipe_kamar_id');
    }

    /* ============================
       🔧 ACCESSORS & MUTATORS
    ============================ */

    // Accessor untuk ikon dengan default
    public function getIkonFormattedAttribute()
    {
        return $this->ikon ?? 'fas fa-check-circle';
    }
}

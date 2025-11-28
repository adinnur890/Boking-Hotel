<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Checkin extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_reservasi',
        'id_resepsionis',
        'tgl_checkin',
        'jam_checkin',
        'catatan',
        'status'
    ];

    protected $attributes = [
        'catatan' => null,
        'status' => 'checked_in' // ✅ TAMBAH DEFAULT STATUS
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($checkin) {
            if (isset($checkin->catatan) && trim($checkin->catatan) === '') {
                $checkin->catatan = null;
            }
        });

        static::updating(function ($checkin) {
            if (isset($checkin->catatan) && trim($checkin->catatan) === '') {
                $checkin->catatan = null;
            }
        });
    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tgl_checkin' => 'date', // ✅ UBAH JADI 'date' (bukan 'datetime')
        'jam_checkin' => 'string', // ✅ UBAH JADI 'string' (soalnya di table varchar)
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the reservasi that owns the checkin.
     */
    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi');
    }

    /**
     * Get the resepsionis who processed the checkin.
     */
    public function resepsionis()
    {
        return $this->belongsTo(User::class, 'id_resepsionis'); // ✅ PERBAIKI RELASI
    }
}

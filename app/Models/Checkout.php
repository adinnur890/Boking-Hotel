<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Checkout extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_reservasi',
        'id_resepsionis', 
        'tgl_checkout',
        'jam_checkout'
    ];

    protected $casts = [
        'tgl_checkout' => 'date'
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi');
    }

    public function resepsionis()
    {
        return $this->belongsTo(User::class, 'id_resepsionis');
    }


}

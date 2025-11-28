<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $table = 'hotels'; // opsional, tapi disarankan

    protected $fillable = [
        'nama_hotel',
        'alamat',
        'deskripsi',
        'foto',
    ];

    public function kamars()
    {
        return $this->hasMany(Kamar::class, 'id_hotel');
    }
}

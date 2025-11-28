<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $table = 'guests'; // Pastikan table-nya guests
    protected $fillable = ['name', 'email', 'phone', 'identity_number', 'loyalty_points'];
}

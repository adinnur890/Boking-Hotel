<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['reservation_id', 'amount', 'payment_method', 'payment_status', 'paid_at', 'processed_by'];

    protected $casts = ['paid_at' => 'datetime'];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}

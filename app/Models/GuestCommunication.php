<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GuestCommunication extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_reservasi',
        'type',
        'direction', 
        'message',
        'status',
        'handled_by',
        'handled_at'
    ];

    protected $casts = [
        'handled_at' => 'datetime',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi');
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function getTypeIconAttribute()
    {
        return match($this->type) {
            'phone' => '📞',
            'fax' => '📠', 
            'email' => '📧',
            'whatsapp' => '💬',
            default => '📝'
        };
    }
}
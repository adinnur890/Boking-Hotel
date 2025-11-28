<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'reservation_code', 'guest_name', 'guest_email', 'guest_phone', 'guest_id_card',
        'room_id', 'check_in_date', 'check_out_date', 'number_of_guests',
        'total_price', 'status', 'special_requests', 'checked_in_at', 'checked_out_at', 'created_by'
    ];

    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function checkinLogs()
    {
        return $this->hasMany(CheckinLog::class);
    }

    public function communications()
    {
        return $this->hasMany(GuestCommunication::class);
    }

    public function scopeTodayCheckIn($query)
    {
        return $query->whereDate('check_in_date', today())
            ->whereIn('status', ['confirmed', 'pending']);
    }

    public function scopeTodayCheckOut($query)
    {
        return $query->whereDate('check_out_date', today())
            ->where('status', 'checked_in');
    }
}

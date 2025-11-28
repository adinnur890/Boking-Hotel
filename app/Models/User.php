<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'no_telepon',
        'foto',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ✅ OPTIONAL: Tambahkan accessor untuk format no telp
    public function getNoTeleponFormattedAttribute()
    {
        if (!$this->no_telepon) return '-';

        $phone = preg_replace('/[^0-9]/', '', $this->no_telepon);
        if (strlen($phone) >= 10) {
            return substr($phone, 0, 4) . '-' . substr($phone, 4, 4) . '-' . substr($phone, 8);
        }
        return $this->no_telepon;
    }

    // ✅ OPTIONAL: Mutator untuk sanitize no telp
    public function setNoTeleponAttribute($value)
    {
        if ($value) {
            $this->attributes['no_telepon'] = preg_replace('/[^0-9]/', '', $value);
        } else {
            $this->attributes['no_telepon'] = null;
        }
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pelanggan extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pelanggans';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_telp',
        'alamat',
        'user_id',
        'foto_profil',
        'tanggal_lahir',
        'jenis_kelamin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'tanggal_lahir' => 'date',
    ];

    protected $appends = [
        'inisial',
        'usia',
        'total_reservasi'
    ];

    /* ============================
       🔗 RELASI MODEL
    ============================ */

    // ✅ Relasi ke Reservasi
    public function reservasis()
    {
        return $this->hasMany(Reservasi::class, 'id_pelanggan');
    }

    // ✅ Relasi ke PermintaanKhusus
    public function permintaanKhusus()
    {
        return $this->hasMany(PermintaanKhusus::class, 'id_pelanggan');
    }

    // ✅ Relasi ke User (jika menggunakan sistem user terpisah)
    public function user()
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    /* ============================
       🔧 SCOPES
    ============================ */

    // ✅ Scope untuk pelanggan aktif (dengan reservasi)
    public function scopeAktif($query)
    {
        return $query->whereHas('reservasis', function($q) {
            $q->whereIn('status', ['unpaid', 'pending', 'confirmed', 'checked_in']);
        });
    }

    // ✅ Scope untuk pencarian
    public function scopeSearch($query, $keyword)
    {
        return $query->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('no_telp', 'like', "%{$keyword}%");
    }

    /* ============================
       🔧 ACCESSORS & MUTATORS
    ============================ */

    // ✅ Accessor untuk inisial nama
    public function getInisialAttribute()
    {
        $names = explode(' ', $this->nama);
        $initials = '';

        foreach ($names as $name) {
            $initials .= strtoupper(substr($name, 0, 1));
            if (strlen($initials) >= 2) break;
        }

        return $initials;
    }

    // ✅ Accessor untuk usia
    public function getUsiaAttribute()
    {
        if ($this->tanggal_lahir) {
            return \Carbon\Carbon::parse($this->tanggal_lahir)->age;
        }
        return null;
    }

    // ✅ Accessor untuk total reservasi
    public function getTotalReservasiAttribute()
    {
        return $this->reservasis()->count();
    }

    // ✅ Accessor untuk no telepon yang diformat
    public function getNoTelpFormattedAttribute()
    {
        if (!$this->no_telp || $this->no_telp == '-') {
            return '-';
        }

        // Format: 0812-3456-7890
        $phone = preg_replace('/[^0-9]/', '', $this->no_telp);
        if (strlen($phone) >= 10) {
            return substr($phone, 0, 4) . '-' . substr($phone, 4, 4) . '-' . substr($phone, 8);
        }

        return $this->no_telp;
    }

    // ✅ Accessor untuk nama dengan gelar (jika ada jenis kelamin)
    public function getNamaLengkapAttribute()
    {
        if ($this->jenis_kelamin) {
            $prefix = $this->jenis_kelamin == 'L' ? 'Mr. ' : 'Ms. ';
            return $prefix . $this->nama;
        }
        return $this->nama;
    }

    // ✅ Mutator untuk email (selalu lowercase)
    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower($value);
    }

    // ✅ Mutator untuk nama (proper case)
    public function setNamaAttribute($value)
    {
        $this->attributes['nama'] = ucwords(strtolower($value));
    }

    // ✅ Mutator untuk no telepon (hanya angka)
    public function setNoTelpAttribute($value)
    {
        if ($value) {
            $this->attributes['no_telp'] = preg_replace('/[^0-9]/', '', $value);
        } else {
            $this->attributes['no_telp'] = null;
        }
    }

    /* ============================
       🔧 METHOD BANTU
    ============================ */

    // ✅ Cek apakah pelanggan memiliki reservasi aktif
    public function hasActiveReservation()
    {
        return $this->reservasis()
            ->whereIn('status', ['unpaid', 'pending', 'confirmed', 'checked_in'])
            ->exists();
    }

    // ✅ Dapatkan reservasi aktif terbaru
    public function getActiveReservation()
    {
        return $this->reservasis()
            ->with('kamar')
            ->whereIn('status', ['unpaid', 'pending', 'confirmed', 'checked_in'])
            ->orderBy('tgl_checkin', 'desc')
            ->first();
    }

    // ✅ Dapatkan riwayat reservasi
    public function getReservationHistory()
    {
        return $this->reservasis()
            ->with('kamar')
            ->orderBy('tgl_checkin', 'desc')
            ->get();
    }

    // ✅ Hitung total pengeluaran
    public function getTotalSpent()
    {
        return $this->reservasis()
            ->whereIn('status', ['checked_out', 'confirmed'])
            ->sum('total_harga');
    }

    // ✅ Format total pengeluaran
    public function getTotalSpentFormatted()
    {
        return 'Rp ' . number_format($this->getTotalSpent(), 0, ',', '.');
    }

    // ✅ Cek apakah email terverifikasi
    public function isVerified()
    {
        return !is_null($this->email_verified_at);
    }

    // ✅ Dapatkan statistik reservasi
    public function getReservationStats()
    {
        return [
            'total' => $this->reservasis()->count(),
            'active' => $this->reservasis()
                ->whereIn('status', ['unpaid', 'pending', 'confirmed', 'checked_in'])
                ->count(),
            'completed' => $this->reservasis()
                ->where('status', 'checked_out')
                ->count(),
            'cancelled' => $this->reservasis()
                ->where('status', 'cancelled')
                ->count(),
        ];
    }

    // ✅ Update profil pelanggan
    public function updateProfile($data)
    {
        $allowedFields = ['nama', 'no_telp', 'alamat', 'tanggal_lahir', 'jenis_kelamin'];

        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $this->$key = $value;
            }
        }

        return $this->save();
    }

    // ✅ Buat pelanggan dari data user
    public static function createFromUser($userData)
    {
        return self::create([
            'nama' => $userData['name'],
            'email' => $userData['email'],
            'password' => bcrypt($userData['password'] ?? 'password123'),
            'no_telp' => $userData['no_telp'] ?? null,
            'alamat' => $userData['alamat'] ?? null,
        ]);
    }

    /* ============================
       🔧 EVENT HANDLERS
    ============================ */

    protected static function boot()
    {
        parent::boot();

        // ✅ Auto-create pelanggan ketika user dibuat (jika perlu)
        static::creating(function ($pelanggan) {
            if (empty($pelanggan->password)) {
                $pelanggan->password = bcrypt('password123');
            }
        });

        // ✅ Update relasi ketika pelanggan dihapus
        static::deleting(function ($pelanggan) {
            // Handle soft delete atau update relasi
            // $pelanggan->reservasis()->update(['id_pelanggan' => null]);
        });
    }
}

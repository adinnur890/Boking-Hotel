<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamars';

    protected $fillable = [
        'id_hotel',
        'tipe_kamar_id',
        'no_kamar',
        'nama_kamar', // ✅ TAMBAHKAN nama_kamar
        'harga',
        'status',
        'deskripsi',
        'fasilitas',
        'kapasitas',
        'ukuran',
        'gambar',
        'lantai',
        'view',
        'smoking',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'kapasitas' => 'integer',
        'ukuran' => 'integer',
        'lantai' => 'integer',
        'smoking' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = [
        'status_text',
        'harga_formatted',
        'fasilitas_list',
        'is_tersedia',
    ];

    /* ============================
       🔗 RELASI MODEL
    ============================ */

    // ✅ Relasi ke Hotel
    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'id_hotel');
    }

    // ✅ Relasi ke TipeKamar
    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class, 'tipe_kamar_id');
    }

    // ✅ Relasi ke Reservasi
    public function reservasis()
    {
        return $this->hasMany(Reservasi::class, 'id_kamar');
    }

    // ✅ Relasi ke Review/Rating (jika ada)
    // public function reviews()
    // {
    //     return $this->hasMany(Review::class, 'id_kamar');
    // }

    /* ============================
       🔧 SCOPES
    ============================ */

    // ✅ Scope untuk kamar tersedia
    public function scopeTersedia($query)
    {
        return $query->where('status', 'tersedia');
    }

    // ✅ Scope untuk kamar dengan tipe tertentu
    public function scopeTipe($query, $tipe)
    {
        return $query->where('tipe_kamar', $tipe);
    }

    // ✅ Scope untuk filter harga
    public function scopeHargaRange($query, $min, $max)
    {
        return $query->whereBetween('harga', [$min, $max]);
    }

    // ✅ Scope untuk filter kapasitas
    public function scopeKapasitas($query, $jumlah)
    {
        return $query->where('kapasitas', '>=', $jumlah);
    }

    /* ============================
       🔧 ACCESSORS & MUTATORS
    ============================ */

    // ✅ Accessor untuk status text
    public function getStatusTextAttribute()
    {
        $statusMap = [
            'tersedia' => 'Tersedia',
            'dipesan' => 'Dipesan',
            'terisi' => 'Terisi',
            'maintenance' => 'Maintenance',
        ];

        return $statusMap[$this->status] ?? $this->status;
    }

    // ✅ Accessor untuk harga formatted
    public function getHargaFormattedAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // ✅ Accessor untuk harga per malam
    public function getHargaPerMalamAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.') . ' / malam';
    }

    // ✅ Accessor untuk fasilitas sebagai array
    public function getFasilitasListAttribute()
    {
        if (empty($this->fasilitas)) {
            return [];
        }

        return is_array($this->fasilitas) ? $this->fasilitas : explode(',', $this->fasilitas);
    }

    // ✅ Accessor untuk cek ketersediaan
    public function getIsTersediaAttribute()
    {
        return $this->status === 'tersedia';
    }

    // ✅ Accessor untuk gambar utama
    public function getGambarUtamaAttribute()
    {
        if ($this->gambar) {
            return $this->gambar;
        }

        // Default image
        return 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=400&h=250&fit=crop';
    }

    // ✅ Accessor untuk ukuran formatted
    public function getUkuranFormattedAttribute()
    {
        return $this->ukuran ? $this->ukuran . ' m²' : '32 m²';
    }

    // ✅ Mutator untuk fasilitas (simpan sebagai string)
    public function setFasilitasAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['fasilitas'] = implode(',', $value);
        } else {
            $this->attributes['fasilitas'] = $value;
        }
    }

    // ✅ Mutator untuk no_kamar (uppercase)
    public function setNoKamarAttribute($value)
    {
        $this->attributes['no_kamar'] = strtoupper($value);
    }

    /* ============================
       🔧 METHOD BANTU
    ============================ */

    // ✅ Cek ketersediaan kamar untuk periode tertentu
    public function isAvailableForDates($checkin, $checkout)
    {
        if (!$this->is_tersedia) {
            return false;
        }

        // Cek apakah ada reservasi yang bertabrakan
        $conflictingReservation = $this->reservasis()
            ->where(function($query) use ($checkin, $checkout) {
                $query->whereBetween('tgl_checkin', [$checkin, $checkout])
                      ->orWhereBetween('tgl_checkout', [$checkin, $checkout])
                      ->orWhere(function($q) use ($checkin, $checkout) {
                          $q->where('tgl_checkin', '<=', $checkin)
                            ->where('tgl_checkout', '>=', $checkout);
                      });
            })
            ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
            ->exists();

        return !$conflictingReservation;
    }

    // ✅ Update status kamar
    public function updateStatus($status)
    {
        $allowedStatuses = ['tersedia', 'dipesan', 'terisi', 'maintenance'];

        if (in_array($status, $allowedStatuses)) {
            $this->update(['status' => $status]);
            return true;
        }

        return false;
    }

    // ✅ Validasi kapasitas
    public function canAccommodate($jumlahDewasa, $jumlahAnak = 0)
    {
        $totalTamu = $jumlahDewasa + $jumlahAnak;
        return $totalTamu <= $this->kapasitas;
    }

    // ✅ Hitung harga untuk periode tertentu
    public function calculateHargaUntukPeriode($checkin, $checkout)
    {
        $checkinDate = \Carbon\Carbon::parse($checkin);
        $checkoutDate = \Carbon\Carbon::parse($checkout);
        $jumlahMalam = $checkinDate->diffInDays($checkoutDate);

        return $this->harga * max(1, $jumlahMalam); // Minimal 1 malam
    }

    // ✅ Dapatkan fasilitas untuk display
    public function getFasilitasForDisplay()
    {
        $defaultFasilitas = ['WiFi', 'AC', 'TV', 'Kamar Mandi'];

        if (!empty($this->fasilitas_list)) {
            return $this->fasilitas_list;
        }

        return $defaultFasilitas;
    }

    /* ============================
       🔧 EVENT HANDLERS
    ============================ */

    protected static function boot()
    {
        parent::boot();

        // ✅ Auto-set nilai default
        static::creating(function ($kamar) {
            if (empty($kamar->status)) {
                $kamar->status = 'tersedia';
            }
            if (empty($kamar->kapasitas)) {
                $kamar->kapasitas = 2;
            }
            if (empty($kamar->ukuran)) {
                $kamar->ukuran = 32;
            }
        });
    }
}

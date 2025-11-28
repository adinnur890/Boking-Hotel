<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Reservasi extends Model
{
    use HasFactory;

    protected $table = 'reservasis';

    /* =====================================================
       🧱 FIELD YANG BISA DIISI MASS ASSIGNMENT
    ====================================================== */
    protected $fillable = [
        'kode_booking',
        'id_pelanggan',
        'id_kamar',
        'tgl_checkin',
        'tgl_checkout',
        'jumlah_tamu',
        'total_harga',
        'dp_dibayar',
        'status',
        'metode_pembayaran',
        'permintaan_khusus',
        'catatan_tambahan',
        'bukti_pembayaran',
        'tgl_reservasi',
        'jumlah_dewasa',
        'jumlah_anak',
        'subtotal',
        'pajak',
        'biaya_admin',
        'nama_pemesan',
        'email_pemesan',
        'no_telepon_pemesan',
        'no_ktp',
    ];

    /* =====================================================
       🕒 CASTS UNTUK FIELD TANGGAL & NOMINAL
    ====================================================== */
    protected $casts = [
        'tgl_reservasi' => 'datetime',
        'tgl_checkin'   => 'date',
        'tgl_checkout'  => 'date',
        'total_harga'   => 'decimal:2',
        'dp_dibayar'    => 'decimal:2',
        'subtotal'      => 'decimal:2',
        'pajak'         => 'decimal:2',
        'biaya_admin'   => 'decimal:2',
    ];

    /* =====================================================
       🔗 RELASI MODEL
    ====================================================== */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_pelanggan');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'id_kamar');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_reservasi');
    }

    public function checkins()
    {
        return $this->hasMany(Checkin::class, 'id_reservasi');
    }

    /* =====================================================
       🔍 QUERY SCOPES
    ====================================================== */
    public function scopeAktif($query)
    {
        return $query->whereIn('status', ['pending', 'confirmed', 'paid', 'waiting_payment']);
    }

    public function scopeByPelanggan($query, $pelangganId)
    {
        return $query->where('id_pelanggan', $pelangganId);
    }

    /* =====================================================
       ⚙️ ACCESSORS (Getter Otomatis)
    ====================================================== */
    public function getStatusTextAttribute()
    {
        return match ($this->status) {
            'pending'          => 'Menunggu Pembayaran',
            'waiting_payment'  => 'Menunggu Verifikasi',
            'paid'             => 'Lunas',
            'confirmed'        => 'Dikonfirmasi',
            'cancelled'        => 'Dibatalkan',
            'completed'        => 'Selesai',
            default            => ucfirst($this->status),
        };
    }

    public function getJumlahMalamAttribute()
    {
        if ($this->tgl_checkin && $this->tgl_checkout) {
            return Carbon::parse($this->tgl_checkin)->diffInDays(Carbon::parse($this->tgl_checkout));
        }
        return 1;
    }

    public function getTotalHargaFormattedAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    public function getTglCheckinFormattedAttribute()
    {
        return $this->tgl_checkin ? Carbon::parse($this->tgl_checkin)->format('d M Y') : '-';
    }

    public function getTglCheckoutFormattedAttribute()
    {
        return $this->tgl_checkout ? Carbon::parse($this->tgl_checkout)->format('d M Y') : '-';
    }

    public function getCanEditAttribute()
    {
        return $this->status === 'pending';
    }

    public function getCanCancelAttribute()
    {
        return in_array($this->status, ['pending', 'waiting_payment']);
    }

    public function getSisaPembayaranAttribute()
    {
        return max(0, $this->total_harga - ($this->dp_dibayar ?? 0));
    }

    /* =====================================================
       🧮 HELPER METHODS
    ====================================================== */
    public static function generateKodeBooking()
    {
        $prefix = 'RSV';
        $date = date('Ymd');
        $random = rand(100, 999);
        return $prefix . $date . $random;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($reservasi) {
            if (empty($reservasi->kode_booking)) {
                $reservasi->kode_booking = self::generateKodeBooking();
            }

            if (empty($reservasi->status)) {
                $reservasi->status = 'pending';
            }
        });
    }

    public function updateStatus($status)
    {
        $this->update(['status' => $status]);

        if ($this->kamar && method_exists($this->kamar, 'updateStatus')) {
            $kamarStatus = match ($status) {
                'confirmed', 'paid' => 'terbooking',
                'completed', 'cancelled' => 'tersedia',
                default => 'tersedia',
            };
            $this->kamar->update(['status' => $kamarStatus]);
        }
    }

    public function calculateTotalHarga($hargaKamar, $jumlahMalam)
    {
        $subtotal = $hargaKamar * $jumlahMalam;
        $pajak = $subtotal * 0.1;
        return $subtotal + $pajak;
    }

    public static function isKamarTersedia($kamarId, $checkin, $checkout, $excludeId = null)
    {
        $query = self::where('id_kamar', $kamarId)
            ->where(function ($q) use ($checkin, $checkout) {
                $q->whereBetween('tgl_checkin', [$checkin, $checkout])
                  ->orWhereBetween('tgl_checkout', [$checkin, $checkout])
                  ->orWhere(function ($q) use ($checkin, $checkout) {
                      $q->where('tgl_checkin', '<=', $checkin)
                        ->where('tgl_checkout', '>=', $checkout);
                  });
            })
            ->whereIn('status', ['pending', 'confirmed', 'paid']);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->count() === 0;
    }

    public static function getReservasiAktifUser($userId)
    {
        return self::with('kamar')
            ->where('id_pelanggan', $userId)
            ->whereIn('status', ['pending', 'confirmed', 'paid', 'waiting_payment'])
            ->orderBy('tgl_checkin', 'asc')
            ->get();
    }

    public function confirmPayment($buktiPath = null)
    {
        $this->update([
            'status' => 'paid',
            'bukti_pembayaran' => $buktiPath ?? $this->bukti_pembayaran,
        ]);

        return $this;
    }
}

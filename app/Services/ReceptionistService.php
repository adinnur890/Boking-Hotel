<?php

namespace App\Services;

use App\Models\Reservasi;
use App\Models\Kamar;
use App\Models\Checkin;
use App\Models\Checkout;
use App\Models\Pembayaran;
use App\Models\GuestCommunication;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReceptionistService
{
    // 1. Check-in Manual
    public function checkInGuest(int $reservasiId, array $data)
    {
        return DB::transaction(function () use ($reservasiId, $data) {
            $reservasi = Reservasi::with('kamar')->findOrFail($reservasiId);
            
            if (!in_array($reservasi->status, ['confirmed', 'paid'])) {
                throw new \Exception('Reservasi tidak dapat di-check-in. Status: ' . $reservasi->status);
            }

            // Update reservasi status
            $reservasi->update(['status' => 'checked_in']);
            
            // Update kamar status
            $reservasi->kamar->update(['status' => 'terisi']);

            // Create checkin record
            $checkin = Checkin::create([
                'id_reservasi' => $reservasi->id,
                'id_resepsionis' => auth()->id(),
                'tgl_checkin' => now()->toDateString(),
                'jam_checkin' => now()->toTimeString(),
                'checkin_type' => $data['checkin_type'] ?? 'manual',
                'catatan' => $data['catatan'] ?? null,
                'guest_documents' => $data['guest_documents'] ?? null,
                'additional_charges' => $data['additional_charges'] ?? 0,
                'status' => 'checked_in'
            ]);

            return $reservasi->fresh(['kamar', 'user']);
        });
    }

    // 2. Buat Reservasi Baru (Walk-in/Manual)
    public function createWalkInReservation(array $data)
    {
        return DB::transaction(function () use ($data) {
            $kamar = Kamar::findOrFail($data['id_kamar']);
            
            if (!$kamar->isAvailableForDates($data['tgl_checkin'], $data['tgl_checkout'])) {
                throw new \Exception('Kamar tidak tersedia untuk tanggal tersebut');
            }

            $checkin = Carbon::parse($data['tgl_checkin']);
            $checkout = Carbon::parse($data['tgl_checkout']);
            $jumlahMalam = $checkout->diffInDays($checkin);
            $subtotal = $kamar->harga * $jumlahMalam;
            $pajak = $subtotal * 0.1;
            $totalHarga = $subtotal + $pajak;

            $reservasi = Reservasi::create([
                'kode_booking' => Reservasi::generateKodeBooking(),
                'nama_pemesan' => $data['nama_pemesan'],
                'email_pemesan' => $data['email_pemesan'],
                'no_telepon_pemesan' => $data['no_telepon_pemesan'],
                'no_ktp' => $data['no_ktp'] ?? null,
                'id_kamar' => $kamar->id,
                'tgl_checkin' => $data['tgl_checkin'],
                'tgl_checkout' => $data['tgl_checkout'],
                'jumlah_tamu' => $data['jumlah_tamu'],
                'jumlah_dewasa' => $data['jumlah_dewasa'] ?? $data['jumlah_tamu'],
                'jumlah_anak' => $data['jumlah_anak'] ?? 0,
                'subtotal' => $subtotal,
                'pajak' => $pajak,
                'total_harga' => $totalHarga,
                'dp_dibayar' => $data['dp_dibayar'] ?? 0,
                'status' => $data['langsung_checkin'] ? 'paid' : 'confirmed',
                'metode_pembayaran' => $data['metode_pembayaran'] ?? 'cash',
                'permintaan_khusus' => $data['permintaan_khusus'] ?? null,
                'tgl_reservasi' => now(),
            ]);

            $kamar->update(['status' => $data['langsung_checkin'] ? 'terisi' : 'dipesan']);

            // Jika langsung check-in
            if ($data['langsung_checkin']) {
                $this->checkInGuest($reservasi->id, [
                    'checkin_type' => 'walk_in',
                    'catatan' => 'Walk-in guest - langsung check-in'
                ]);
            }

            return $reservasi->fresh(['kamar']);
        });
    }

    // 3. Lihat Check-in Hari Ini
    public function getTodayCheckIns()
    {
        return Reservasi::with(['kamar', 'pelanggan'])
            ->whereDate('tgl_checkin', today())
            ->whereIn('status', ['unpaid', 'paid'])
            ->distinct()
            ->orderBy('tgl_checkin')
            ->get();
    }

    // 4. Lihat Check-out Hari Ini  
    public function getTodayCheckOuts()
    {
        return Reservasi::with(['kamar'])
            ->whereDate('tgl_checkout', today())
            ->where('status', 'paid')
            ->orderBy('tgl_checkout')
            ->get();
    }

    // 5. Data Kamar Real-time
    public function getRoomsData()
    {
        return Kamar::with(['tipeKamar', 'reservasis' => function($query) {
            $query->where('status', 'checked_in')
                  ->orWhere(function($q) {
                      $q->whereIn('status', ['confirmed', 'paid'])
                        ->whereDate('tgl_checkin', '<=', today())
                        ->whereDate('tgl_checkout', '>=', today());
                  });
        }])->get()->map(function ($kamar) {
            $currentReservasi = $kamar->reservasis->first();
            return [
                'id' => $kamar->id,
                'no_kamar' => $kamar->no_kamar,
                'tipe_kamar' => $kamar->tipeKamar?->nama ?? 'Standard',
                'status' => $kamar->status,
                'status_text' => $kamar->status_text,
                'harga' => $kamar->harga_formatted,
                'current_guest' => $currentReservasi?->nama_pemesan,
                'checkout_date' => $currentReservasi?->tgl_checkout_formatted,
                'kode_booking' => $currentReservasi?->kode_booking,
                'kapasitas' => $kamar->kapasitas,
            ];
        });
    }

    // Check-out Guest
    public function checkOutGuest(int $reservasiId, array $data = [])
    {
        return DB::transaction(function () use ($reservasiId, $data) {
            $reservasi = Reservasi::with('kamar')->findOrFail($reservasiId);
            
            if ($reservasi->status !== 'checked_in') {
                throw new \Exception('Reservasi tidak dalam status checked-in');
            }

            $totalBill = $reservasi->total_harga;
            $additionalCharges = $data['additional_charges'] ?? 0;
            $finalBill = $totalBill + $additionalCharges;

            // Create checkout record
            $checkout = Checkout::create([
                'id_reservasi' => $reservasi->id,
                'id_resepsionis' => auth()->id(),
                'tgl_checkout' => now()->toDateString(),
                'jam_checkout' => now()->toTimeString(),
                'total_bill' => $finalBill,
                'additional_charges' => $additionalCharges,
                'damage_notes' => $data['damage_notes'] ?? null,
                'status' => 'completed'
            ]);

            // Proses pembayaran tambahan jika ada
            if ($additionalCharges > 0) {
                Pembayaran::create([
                    'id_reservasi' => $reservasi->id,
                    'jumlah' => $additionalCharges,
                    'metode_pembayaran' => $data['metode_pembayaran'] ?? 'cash',
                    'status' => 'lunas',
                    'tgl_pembayaran' => now(),
                    'keterangan' => 'Biaya tambahan checkout'
                ]);
            }

            // Update status
            $reservasi->update(['status' => 'completed']);
            $reservasi->kamar->update(['status' => 'tersedia']);

            return $reservasi->fresh(['kamar']);
        });
    }

    // Dashboard Summary Data Real-time
    public function getDashboardSummary()
    {
        $today = today();
        
        return [
            // Check-in/out hari ini
            'today_checkins' => Reservasi::whereDate('tgl_checkin', $today)
                ->whereIn('status', ['unpaid', 'paid'])
                ->count(),
            'completed_checkins' => Checkin::whereDate('tgl_checkin', $today)
                ->count(),
            'today_checkouts' => Reservasi::whereDate('tgl_checkout', $today)
                ->where('status', 'paid')
                ->count(),
            'completed_checkouts' => DB::table('checkouts')
                ->whereDate('tgl_checkout', $today)
                ->count(),
            
            // Status kamar
            'total_rooms' => Kamar::count(),
            'occupied_rooms' => Kamar::where('status', 'terisi')->count(),
            'available_rooms' => Kamar::where('status', 'tersedia')->count(),
            'reserved_rooms' => Kamar::where('status', 'dipesan')->count(),
            'maintenance_rooms' => Kamar::where('status', 'maintenance')->count(),
            
            // Komunikasi & operasional
            'pending_communications' => 0,
            'today_communications' => 0,
            
            // Revenue hari ini
            'today_revenue' => Pembayaran::whereDate('tgl_pembayaran', $today)
                ->where('status', 'lunas')->sum('jumlah'),
            'pending_payments' => Reservasi::where('status', 'pending')
                ->get()
                ->sum('sisa_pembayaran'),
            
            // Metrics
            'occupancy_rate' => $this->calculateOccupancyRate(),
            'avg_daily_rate' => $this->calculateAverageDailyRate(),
            
            // Walk-in today
            'walk_in_today' => 0,
        ];
    }

    // Communication Management
    public function createCommunication(array $data)
    {
        return GuestCommunication::create([
            'id_reservasi' => $data['id_reservasi'],
            'type' => $data['type'],
            'direction' => $data['direction'] ?? 'incoming',
            'message' => $data['message'],
            'status' => 'pending'
        ]);
    }

    public function getPendingCommunications()
    {
        return collect([]);
    }

    public function respondToCommunication(int $commId, string $response)
    {
        $comm = GuestCommunication::findOrFail($commId);
        $comm->update([
            'status' => 'responded',
            'handled_by' => auth()->id(),
            'handled_at' => now()
        ]);

        // Create response record
        return GuestCommunication::create([
            'id_reservasi' => $comm->id_reservasi,
            'type' => $comm->type,
            'direction' => 'outgoing',
            'message' => $response,
            'status' => 'responded',
            'handled_by' => auth()->id(),
            'handled_at' => now()
        ]);
    }

    private function calculateOccupancyRate(): float
    {
        $totalRooms = Kamar::count();
        $occupiedRooms = Kamar::whereIn('status', ['terisi', 'dipesan'])->count();
        
        return $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 2) : 0;
    }

    private function calculateAverageDailyRate(): float
    {
        $today = today();
        $todayReservations = Reservasi::whereDate('tgl_checkin', '<=', $today)
            ->whereDate('tgl_checkout', '>=', $today)
            ->where('status', 'checked_in');
            
        $totalRevenue = $todayReservations->sum('total_harga');
        $occupiedRooms = $todayReservations->count();
        
        return $occupiedRooms > 0 ? round($totalRevenue / $occupiedRooms, 2) : 0;
    }
}

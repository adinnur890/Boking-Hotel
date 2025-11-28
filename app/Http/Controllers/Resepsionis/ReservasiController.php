<?php
namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Reservasi;
use App\Models\Kamar;
use App\Models\Pelanggan;
use App\Models\Checkin;
use App\Models\Checkout;

class ReservasiController extends Controller
{
    const STATUS_PENDING = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_CHECKED_IN = 'checked_in';
    const STATUS_CHECKED_OUT = 'checked_out';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_PAID = 'paid';

    // Resourceful methods
    public function index()
    {
        $reservasis = Reservasi::with(['kamar', 'pelanggan'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('resepsionis.reservasi.index', compact('reservasis'));
    }

    public function create()
    {
        $kamars = Kamar::with('tipeKamar')->where('status', 'tersedia')->get();
        return view('resepsionis.reservasi.create', compact('kamars'));
    }

    public function store(Request $request)
    {
        \Log::info('STORE METHOD REACHED', $request->all());
        
        $validated = $request->validate([
            'nama_pemesan' => 'required|string|max:255',
            'email_pemesan' => 'required|email',
            'no_telepon_pemesan' => 'required|string|max:20',
            'no_ktp' => 'nullable|string|max:20',
            'id_kamar' => 'required|exists:kamars,id',
            'tgl_checkin' => 'required|date',
            'tgl_checkout' => 'required|date|after:tgl_checkin',
            'jumlah_tamu' => 'required|integer|min:1',
            'jumlah_dewasa' => 'nullable|integer|min:1',
            'jumlah_anak' => 'nullable|integer|min:0',
            'dp_dibayar' => 'nullable|numeric|min:0',
            'metode_pembayaran' => 'nullable|string',
            'permintaan_khusus' => 'nullable|string',
            'catatan_tambahan' => 'nullable|string',
            'langsung_checkin' => 'nullable|boolean'
        ]);

        try {
            // Cek apakah pelanggan sudah ada berdasarkan email
            $pelanggan = Pelanggan::where('email', $validated['email_pemesan'])->first();
            
            if (!$pelanggan) {
                // Buat pelanggan baru jika belum ada
                $pelanggan = Pelanggan::create([
                    'nama' => $validated['nama_pemesan'],
                    'email' => $validated['email_pemesan'],
                    'no_telepon' => $validated['no_telepon_pemesan'],
                    'no_ktp' => $validated['no_ktp'],
                ]);
            } else {
                // Update data pelanggan yang sudah ada jika diperlukan
                $pelanggan->update([
                    'nama' => $validated['nama_pemesan'],
                    'no_telepon' => $validated['no_telepon_pemesan'],
                    'no_ktp' => $validated['no_ktp'],
                ]);
            }

            $kamar = Kamar::findOrFail($validated['id_kamar']);
            $checkin = Carbon::parse($validated['tgl_checkin']);
            $checkout = Carbon::parse($validated['tgl_checkout']);
            $jumlahMalam = $checkin->diffInDays($checkout);
            $subtotal = $kamar->harga * $jumlahMalam;
            $pajak = $subtotal * 0.1;
            $biayaAdmin = $subtotal * 0.02;
            $totalHarga = $subtotal + $pajak + $biayaAdmin;

            $kodeBooking = 'RSV-' . date('Ymd') . '-' . strtoupper(Str::random(6));
            
            $reservasi = Reservasi::create([
                'id_pelanggan' => $pelanggan->id,
                'kode_booking' => $kodeBooking,
                'nama_pemesan' => $validated['nama_pemesan'],
                'email_pemesan' => $validated['email_pemesan'],
                'no_telepon_pemesan' => $validated['no_telepon_pemesan'],
                'no_ktp' => $validated['no_ktp'],
                'id_kamar' => $validated['id_kamar'],
                'tgl_checkin' => $validated['tgl_checkin'],
                'tgl_checkout' => $validated['tgl_checkout'],
                'jumlah_tamu' => $validated['jumlah_tamu'],
                'jumlah_dewasa' => $validated['jumlah_dewasa'] ?? $validated['jumlah_tamu'],
                'jumlah_anak' => $validated['jumlah_anak'] ?? 0,
                'subtotal' => $subtotal,
                'pajak' => $pajak,
                'biaya_admin' => $biayaAdmin,
                'total_harga' => $totalHarga,
                'dp_dibayar' => $validated['dp_dibayar'] ?? 0,
                'metode_pembayaran' => $validated['metode_pembayaran'] ?? 'cash',
                'permintaan_khusus' => $validated['permintaan_khusus'],
                'catatan_tambahan' => $validated['catatan_tambahan'],
                'status' => $request->has('langsung_checkin') ? 'paid' : 'unpaid',
                'tgl_reservasi' => now(),
            ]);

            // Update room status based on action
            if ($request->has('langsung_checkin')) {
                $kamar->update(['status' => 'terisi']);
                
                Checkin::create([
                    'id_reservasi' => $reservasi->id,
                    'id_resepsionis' => Auth::id(),
                    'tgl_checkin' => now()->toDateString(),
                    'jam_checkin' => now()->toTimeString(),
                    'status' => 'checked_in'
                ]);
            } else {
                $kamar->update(['status' => 'dipesan']);
            }

            return redirect()->route('resepsionis.dashboard')
                ->with('success', 'Reservasi berhasil dibuat dengan kode: ' . $kodeBooking);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal membuat reservasi: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($id)
    {
        $reservasi = Reservasi::with(['kamar', 'pelanggan'])->findOrFail($id);
        return view('resepsionis.reservasi.show', compact('reservasi'));
    }

    public function edit($id)
    {
        $reservasi = Reservasi::findOrFail($id);
        $kamars = Kamar::all();
        $pelanggans = Pelanggan::all();
        return view('resepsionis.reservasi.edit', compact('reservasi', 'kamars', 'pelanggans'));
    }

    public function update(Request $request, $id)
    {
        $reservasi = Reservasi::findOrFail($id);
        $validated = $request->validate([
            'nama_pemesan' => 'required|string|max:255',
            'email_pemesan' => 'required|email',
            'no_telepon_pemesan' => 'required|string|max:20',
            'kamar_id' => 'required|exists:kamars,id',
            'tgl_checkin' => 'required|date',
            'tgl_checkout' => 'required|date|after:tgl_checkin',
            'jumlah_tamu' => 'required|integer|min:1|max:10',
            'total_harga' => 'required|numeric|min:0',
            'catatan' => 'nullable|string|max:500',
            'no_ktp' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
            'status' => 'required|in:unpaid,paid,batal,cancelled'
        ]);
        try {
            if ($reservasi->id_kamar != $validated['kamar_id']) {
                if ($reservasi->id_kamar && !in_array($reservasi->status, ['paid'])) {
                    Kamar::where('id', $reservasi->id_kamar)->update(['status' => 'tersedia']);
                }
                Kamar::where('id', $validated['kamar_id'])->update(['status' => 'dipesan']);
            }
            
            $reservasi->update([
                'nama_pemesan' => $validated['nama_pemesan'],
                'email_pemesan' => $validated['email_pemesan'],
                'no_telepon_pemesan' => $validated['no_telepon_pemesan'],
                'id_kamar' => $validated['kamar_id'],
                'tgl_checkin' => $validated['tgl_checkin'],
                'tgl_checkout' => $validated['tgl_checkout'],
                'jumlah_tamu' => $validated['jumlah_tamu'],
                'total_harga' => abs($validated['total_harga']),
                'catatan_tambahan' => $validated['catatan'],
                'no_ktp' => $validated['no_ktp'],
                'alamat' => $validated['alamat'],
                'status' => $validated['status']
            ]);
            
            return redirect()->route('resepsionis.reservasi.show', $id)
                ->with('success', 'Reservasi berhasil diupdate');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengupdate reservasi: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $reservasi = Reservasi::findOrFail($id);
            
            if ($reservasi->status === 'paid') {
                return redirect()->back()->with('error', 'Tidak bisa menghapus reservasi yang sudah dibayar!');
            }
            
            DB::beginTransaction();
            
            // Delete related checkins first
            Checkin::where('id_reservasi', $id)->delete();
            
            // Update room status
            if ($reservasi->id_kamar) {
                Kamar::where('id', $reservasi->id_kamar)->update(['status' => 'tersedia']);
            }
            
            // Delete reservation
            $reservasi->delete();
            
            DB::commit();
            
            return redirect()->route('resepsionis.reservasi.index')
                ->with('success', 'Reservasi berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menghapus reservasi: ' . $e->getMessage());
        }
    }

    // ==============================
    // CUSTOM METHODS FOR RECEPTIONIST
    // ==============================

    public function checkinForm($id)
    {
        $reservasi = Reservasi::with(['kamar', 'pelanggan'])->findOrFail($id);
        return view('resepsionis.reservasi.checkin', compact('reservasi'));
    }

    public function checkin(Request $request, $id)
    {
        try {
            $reservasi = Reservasi::with(['kamar'])->findOrFail($id);
            
            if (!in_array($reservasi->status, ['paid', 'unpaid'])) {
                return redirect()->back()->with('error', 'Reservasi tidak bisa check-in. Status: ' . $reservasi->status);
            }

            DB::beginTransaction();
            
            // Update reservation status to paid
            $reservasi->update(['status' => 'paid']);
            
            // Update room status to terisi (occupied)
            DB::table('kamars')->where('id', $reservasi->id_kamar)->update(['status' => 'terisi']);

            // Create checkin record
            Checkin::create([
                'id_reservasi' => $reservasi->id,
                'id_resepsionis' => Auth::id(),
                'tgl_checkin' => now()->toDateString(),
                'jam_checkin' => now()->toTimeString(),
                'status' => 'checked_in'
            ]);
            
            DB::commit();

            return redirect()->route('resepsionis.reservasi.index')
                ->with('success', 'Check-in berhasil! Kamar ' . $reservasi->kamar->no_kamar . ' sekarang terisi.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal check-in: ' . $e->getMessage());
        }
    }

    public function checkoutForm($id)
    {
        $reservasi = Reservasi::with(['kamar', 'pelanggan'])->findOrFail($id);
        
        // Check if already checked out
        $existingCheckout = DB::table('checkouts')->where('id_reservasi', $id)->first();
        if ($existingCheckout) {
            return redirect()->route('resepsionis.reservasi.show', $id)
                ->with('error', 'Reservasi ini sudah di-checkout pada ' . $existingCheckout->tgl_checkout . ' dengan total tagihan Rp ' . number_format($existingCheckout->total_bill));
        }
        
        // Check if reservation status allows checkout
        if ($reservasi->status !== 'paid') {
            return redirect()->route('resepsionis.reservasi.show', $id)
                ->with('error', 'Hanya reservasi dengan status "paid" yang bisa di-checkout. Status saat ini: ' . $reservasi->status);
        }
        
        return view('resepsionis.reservasi.checkout', compact('reservasi'));
    }

    public function checkout(Request $request, $id)
    {
        $validated = $request->validate([
            'additional_charges' => 'nullable|numeric|min:0',
            'damage_notes' => 'nullable|string|max:1000'
        ]);
        
        $reservasi = Reservasi::with(['kamar'])->findOrFail($id);
        
        // Check if already checked out
        $existingCheckout = DB::table('checkouts')->where('id_reservasi', $id)->first();
        if ($existingCheckout) {
            return redirect()->route('resepsionis.reservasi.show', $id)
                ->with('error', 'Reservasi ini sudah di-checkout sebelumnya pada ' . $existingCheckout->tgl_checkout);
        }
        
        if ($reservasi->status !== 'paid') {
            return redirect()->back()->with('error', 'Hanya tamu yang sudah check-in yang bisa checkout. Status saat ini: ' . $reservasi->status);
        }

        try {
            $resepsionis = DB::table('resepsionis')->first();
            
            if (!$resepsionis) {
                return redirect()->back()->with('error', 'Tidak ada data resepsionis di sistem');
            }
            
            // Calculate total bill
            $additionalCharges = $validated['additional_charges'] ?? 0;
            $totalBill = $reservasi->total_harga + $additionalCharges;
            
            // Insert checkout record with billing
            DB::table('checkouts')->insert([
                'id_reservasi' => $reservasi->id,
                'id_resepsionis' => $resepsionis->id,
                'tgl_checkout' => now()->toDateString(),
                'jam_checkout' => now()->toTimeString(),
                'total_bill' => $totalBill,
                'additional_charges' => $additionalCharges,
                'damage_notes' => $validated['damage_notes'],
                'created_at' => now(),
                'updated_at' => now()
            ]);

            DB::beginTransaction();
            
            // Update room status to available after checkout
            DB::table('kamars')->where('id', $reservasi->id_kamar)->update(['status' => 'tersedia']);
            
            // Update reservation status to completed
            DB::table('reservasis')->where('id', $reservasi->id)->update(['status' => 'batal']);
            
            DB::commit();

            return redirect()->route('resepsionis.reservasi.index')
                ->with('success', 'Check-out berhasil! Total tagihan: Rp ' . number_format($totalBill, 0, ',', '.'));
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Checkout failed', [
                'error' => $e->getMessage(),
                'reservasi_id' => $id
            ]);
            return redirect()->back()->with('error', 'Gagal checkout: ' . $e->getMessage());
        }
    }

    public function daftarCheckin()
    {
        $reservasis = Reservasi::with(['pelanggan', 'kamar'])
            ->whereIn('status', ['paid', 'confirmed'])
            ->whereDate('tgl_checkin', '>=', today())
            ->orderBy('tgl_checkin')
            ->get();
        return view('resepsionis.daftar-checkin', compact('reservasis'));
    }

    public function daftarCheckout()
    {
        $reservasis = Reservasi::with(['pelanggan', 'kamar'])
            ->where('status', 'checked_in')
            ->whereDate('tgl_checkout', '>=', today())
            ->orderBy('tgl_checkout')
            ->get();
        return view('resepsionis.daftar-checkout', compact('reservasis'));
    }

    public function dashboard()
    {
        $checkin_today = Reservasi::where('status', 'checked_in')
            ->whereDate('checkin_actual', today())
            ->count();
        $checkout_today = Reservasi::where('status', 'checked_out')
            ->whereDate('checkout_actual', today())
            ->count();
        $kamar_terisi = Kamar::where('status', 'occupied')->count();
        $total_kamar = Kamar::count();
        $kamar_tersedia = Kamar::where('status', 'available')->count();
        $reservasi_checkin_today = Reservasi::whereIn('status', ['paid', 'confirmed'])
            ->whereDate('tgl_checkin', today())
            ->count();
        $reservasi_pending = Reservasi::with(['pelanggan', 'kamar'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        $recent_checkins = Reservasi::with(['pelanggan', 'kamar'])
            ->where('status', 'checked_in')
            ->orderBy('checkin_actual', 'desc')
            ->limit(5)
            ->get();
        return view('resepsionis.dashboard', compact(
            'checkin_today',
            'checkout_today',
            'kamar_terisi',
            'total_kamar',
            'kamar_tersedia',
            'reservasi_checkin_today',
            'reservasi_pending',
            'recent_checkins'
        ));
    }

    public function checkinCepat(Request $request, $id)
    {
        $reservasi = Reservasi::with(['kamar'])->findOrFail($id);
        if (!$reservasi->nama_pemesan || !$reservasi->no_ktp || !$reservasi->no_telepon_pemesan || !$reservasi->email_pemesan) {
            return response()->json([
                'status' => 'incomplete',
                'message' => 'Data tamu belum lengkap',
                'reservasi_id' => $reservasi->id
            ]);
        }
        if (!in_array($reservasi->status, ['paid', 'confirmed'])) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Reservasi belum bisa check-in. Status: ' . $reservasi->status
            ], 422);
        }
        if (!$reservasi->kamar_id) {
            $kamarTersedia = Kamar::where('status', 'available')->first();
            if (!$kamarTersedia) {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Tidak ada kamar tersedia.'
                ], 422);
            }
            $reservasi->kamar_id = $kamarTersedia->id;
            $kamarTersedia->update(['status' => 'occupied']);
        } else {
            $kamar = Kamar::find($reservasi->kamar_id);
            if (!$kamar || $kamar->status !== 'available') {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Kamar tidak tersedia atau sudah terisi.'
                ], 422);
            }
            $kamar->update(['status' => 'occupied']);
        }
        $reservasi->status = 'checked_in';
        $reservasi->checkin_actual = now();
        $reservasi->save();
        if (class_exists(Checkin::class)) {
            Checkin::create([
                'reservasi_id' => $reservasi->id,
                'waktu_checkin' => now(),
                'kamar_id' => $reservasi->kamar_id,
                'pelanggan_id' => $reservasi->pelanggan_id,
                'created_by' => Auth::id()
            ]);
        }
        return response()->json([
            'status' => 'success',
            'message' => 'Check-in berhasil',
            'print_url' => route('resepsionis.reservasi.printCard', $reservasi->id)
        ]);
    }

    public function checkoutCepat($id)
    {
        $reservasi = Reservasi::with(['kamar'])->findOrFail($id);
        if ($reservasi->status !== 'checked_in') {
            return response()->json([
                'status' => 'failed',
                'message' => 'Hanya tamu yang sudah check-in yang bisa checkout.'
            ], 422);
        }
        $reservasi->status = 'checked_out';
        $reservasi->checkout_actual = now();
        $reservasi->save();
        if ($reservasi->kamar) {
            $reservasi->kamar->update(['status' => 'available']);
        }
        if (class_exists(Checkout::class)) {
            Checkout::create([
                'reservasi_id' => $reservasi->id,
                'waktu_checkout' => now(),
                'kamar_id' => $reservasi->kamar_id,
                'created_by' => Auth::id()
            ]);
        }
        return response()->json([
            'status' => 'success',
            'message' => 'Check-out berhasil'
        ]);
    }

    public function confirmReservasi($id)
    {
        $reservasi = Reservasi::findOrFail($id);
        if ($reservasi->status !== 'paid') {
            return response()->json([
                'status' => 'failed',
                'message' => 'Hanya reservasi yang sudah bayar yang bisa dikonfirmasi.'
            ], 422);
        }
        $reservasi->status = 'confirmed';
        $reservasi->save();
        return response()->json([
            'status' => 'success',
            'message' => 'Reservasi berhasil dikonfirmasi'
        ]);
    }

    public function cancelReservasi($id)
    {
        $reservasi = Reservasi::findOrFail($id);
        if (in_array($reservasi->status, ['checked_out', 'cancelled'])) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Tidak bisa membatalkan reservasi yang sudah selesai atau dibatalkan.'
            ], 422);
        }
        $reservasi->status = 'cancelled';
        $reservasi->save();
        if ($reservasi->kamar_id && $reservasi->kamar) {
            $reservasi->kamar->update(['status' => 'available']);
        }
        return response()->json([
            'status' => 'success',
            'message' => 'Reservasi berhasil dibatalkan'
        ]);
    }

    public function printRegistrationCard($id)
    {
        $reservasi = Reservasi::with(['kamar', 'pelanggan'])->findOrFail($id);
        return view('resepsionis.reservasi.registration-card', compact('reservasi'));
    }

    public function showFormDataTamu($id)
    {
        $reservasi = Reservasi::findOrFail($id);
        return response()->json([
            'nama_lengkap' => $reservasi->nama_pemesan,
            'no_ktp' => $reservasi->no_ktp,
            'no_telepon' => $reservasi->no_telepon_pemesan,
            'email' => $reservasi->email_pemesan,
            'alamat' => $reservasi->alamat ?? '',
        ]);
    }

    public function updateDataTamu(Request $request, $id)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'no_ktp' => 'required|string|max:20',
            'no_telepon' => 'required|string|max:20',
            'email' => 'required|email',
            'alamat' => 'required|string|max:255',
        ]);
        $reservasi = Reservasi::findOrFail($id);
        $reservasi->update([
            'nama_pemesan' => $request->nama_lengkap,
            'no_ktp' => $request->no_ktp,
            'no_telepon_pemesan' => $request->no_telepon,
            'email_pemesan' => $request->email,
            'alamat' => $request->alamat,
        ]);
        return response()->json([
            'status' => 'success',
            'message' => 'Data tamu berhasil diperbarui'
        ]);
    }

    public function getAvailableRooms(Request $request)
    {
        $request->validate([
            'checkin' => 'required|date',
            'checkout' => 'required|date|after:checkin'
        ]);
        $checkin = $request->checkin;
        $checkout = $request->checkout;
        $occupiedRoomIds = Reservasi::where(function ($query) use ($checkin, $checkout) {
            $query->whereBetween('tgl_checkin', [$checkin, $checkout])
                ->orWhereBetween('tgl_checkout', [$checkin, $checkout])
                ->orWhere(function ($q) use ($checkin, $checkout) {
                    $q->where('tgl_checkin', '<=', $checkin)
                        ->where('tgl_checkout', '>=', $checkout);
                });
        })
            ->whereIn('status', ['pending', 'confirmed', 'paid', 'checked_in'])
            ->pluck('kamar_id')
            ->toArray();
        $availableRooms = Kamar::where('status', 'available')
            ->whereNotIn('id', $occupiedRoomIds)
            ->get();
        return response()->json([
            'status' => 'success',
            'rooms' => $availableRooms
        ]);
    }

    public function calculateTotalHarga(Request $request)
    {
        $request->validate([
            'kamar_id' => 'required|exists:kamars,id',
            'tgl_checkin' => 'required|date',
            'tgl_checkout' => 'required|date|after:tgl_checkin'
        ]);
        try {
            $kamar = Kamar::findOrFail($request->kamar_id);
            $checkin = Carbon::parse($request->tgl_checkin);
            $checkout = Carbon::parse($request->tgl_checkout);
            $duration = $checkout->diffInDays($checkin);
            $totalHarga = $kamar->harga * $duration;
            return response()->json([
                'success' => true,
                'total_harga' => $totalHarga,
                'duration' => $duration,
                'harga_per_malam' => $kamar->harga
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghitung total harga: ' . $e->getMessage()
            ], 500);
        }
    }
}

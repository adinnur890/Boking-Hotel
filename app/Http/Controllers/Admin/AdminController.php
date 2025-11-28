<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\User;
use App\Models\Reservasi;
use App\Models\Checkin;
use App\Exports\ReservasiExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();
        
        // Kedatangan hari ini (check-in hari ini)
        $kedatanganHariIni = Checkin::whereDate('tgl_checkin', $today)->count();
        
        // Total kamar
        $totalKamar = Kamar::count();
        
        // Kamar terisi (occupied)
        $kamarTerisi = Kamar::where('status', 'terisi')->count();
        
        // Tingkat okupansi
        $tingkatOkupansi = $totalKamar > 0 ? round(($kamarTerisi / $totalKamar) * 100) : 0;
        
        // Pendapatan harian (reservasi yang check-in hari ini)
        $pendapatanHarian = Reservasi::whereHas('checkins', function($q) use ($today) {
            $q->whereDate('tgl_checkin', $today);
        })->sum('total_harga');
        
        // Data untuk chart okupansi (7 hari terakhir)
        $okupansiData = [];
        $okupansiLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $kamarTerisiDate = Kamar::where('status', 'terisi')
                ->whereHas('reservasis', function($q) use ($date) {
                    $q->whereDate('tgl_checkin', '<=', $date)
                      ->whereDate('tgl_checkout', '>=', $date);
                })->count();
            $okupansiData[] = $totalKamar > 0 ? round(($kamarTerisiDate / $totalKamar) * 100) : 0;
            $okupansiLabels[] = $date->locale('id')->isoFormat('ddd');
        }
        
        // Data untuk chart pendapatan (7 hari terakhir)
        $pendapatanData = [];
        $pendapatanLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $revenue = Reservasi::whereHas('checkins', function($q) use ($date) {
                $q->whereDate('tgl_checkin', $date);
            })->sum('total_harga');
            $pendapatanData[] = $revenue;
            $pendapatanLabels[] = $date->locale('id')->isoFormat('ddd');
        }
        
        return view('admin.dashboard', compact(
            'kedatanganHariIni',
            'tingkatOkupansi',
            'pendapatanHarian',
            'okupansiData',
            'okupansiLabels',
            'pendapatanData',
            'pendapatanLabels'
        ));
    }
    public function createResepsionis()
    {
        return view('admin.resepsionis.create');
    }

    public function storeResepsionis(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:resepsionis,email',
            'no_telp' => 'required|string|max:20',
            'password' => 'required|min:6',
        ]);
        \App\Models\Resepsionis::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'no_telp' => $validated['no_telp'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
        ]);
        return redirect()->route('admin.resepsionis.index')->with('success', 'Resepsionis berhasil ditambahkan!');
    }

    public function showResepsionis($id)
    {
        $resepsionis = \App\Models\Resepsionis::findOrFail($id);
        return view('admin.resepsionis.show', compact('resepsionis'));
    }

    public function editResepsionis($id)
    {
        $resepsionis = \App\Models\Resepsionis::findOrFail($id);
        return view('admin.resepsionis.edit', compact('resepsionis'));
    }

    public function updateResepsionis(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:resepsionis,email,'.$id,
            'no_telp' => 'required|string|max:20',
            'password' => 'nullable|min:6',
        ]);
        $resepsionis = \App\Models\Resepsionis::findOrFail($id);
        $updateData = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'no_telp' => $validated['no_telp'],
        ];
        if ($request->filled('password')) {
            $updateData['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);
        }
        $resepsionis->update($updateData);
        return redirect()->route('admin.resepsionis.index')->with('success', 'Resepsionis berhasil diupdate!');
    }

    public function destroyResepsionis($id)
    {
        $resepsionis = \App\Models\Resepsionis::findOrFail($id);
        $resepsionis->delete();
        return redirect()->route('admin.resepsionis.index')->with('success', 'Resepsionis berhasil dihapus!');
    }
    /**
     * Tampilkan daftar resepsionis
     */
    public function indexResepsionis()
    {
        $resepsionis = \App\Models\Resepsionis::orderBy('nama', 'asc')->paginate(10);
        return view('admin.resepsionis.index', compact('resepsionis'));
    }
    /**
     * Tampilkan daftar reservasi untuk admin
     */
    public function indexReservasi()
    {
        $reservasis = \App\Models\Reservasi::with(['kamar', 'pelanggan', 'user'])->orderByDesc('created_at')->paginate(20);
        return view('admin.reservasi.index', compact('reservasis'));
    }
    // ... method-method yang sudah ada ...

    /**
     * Show form untuk membuat reservasi baru
     */
    public function createReservasi()
    {
        $kamars = Kamar::where('status', 'available')->get();
        $pelanggans = User::where('role', 'pelanggan')->get();

        return view('admin.reservasi.create', compact('kamars', 'pelanggans'));
    }

    /**
     * Simpan reservasi baru
     */
    public function storeReservasi(Request $request)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'nullable|exists:users,id',
            'nama_pemesan' => 'required|string|max:255',
            'email_pemesan' => 'required|email',
            'no_telepon' => 'required|string',
            'kamar_id' => 'required|exists:kamar,id',
            'tgl_checkin' => 'required|date',
            'tgl_checkout' => 'required|date|after:tgl_checkin',
            'jumlah_tamu' => 'required|integer|min:1',
            'total_harga' => 'required|numeric|min:0',
            'catatan' => 'nullable|string'
        ]);

        try {
            // Generate kode booking unik
            $kodeBooking = 'BKG-' . date('Ymd') . '-' . strtoupper(Str::random(6));

            $reservasi = Reservasi::create([
                'kode_booking' => $kodeBooking,
                'id_pelanggan' => $validated['id_pelanggan'],
                'nama_pemesan' => $validated['nama_pemesan'],
                'email_pemesan' => $validated['email_pemesan'],
                'no_telepon' => $validated['no_telepon'],
                'kamar_id' => $validated['kamar_id'],
                'tgl_checkin' => $validated['tgl_checkin'],
                'tgl_checkout' => $validated['tgl_checkout'],
                'jumlah_tamu' => $validated['jumlah_tamu'],
                'total_harga' => $validated['total_harga'],
                'catatan' => $validated['catatan'],
                'status' => 'pending'
            ]);

            // Update status kamar jadi reserved
            Kamar::where('id', $validated['kamar_id'])->update(['status' => 'reserved']);

            return redirect()->route('admin.reservasi.index')
                ->with('success', 'Reservasi berhasil dibuat dengan kode: ' . $kodeBooking);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal membuat reservasi: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show form untuk edit reservasi
     */
    public function editReservasi(Reservasi $reservasi)
    {
        $kamars = Kamar::all();
        $pelanggans = User::where('role', 'pelanggan')->get();

        return view('admin.reservasi.edit', compact('reservasi', 'kamars', 'pelanggans'));
    }

    /**
     * Update reservasi
     */
    public function updateReservasi(Request $request, Reservasi $reservasi)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'nullable|exists:users,id',
            'nama_pemesan' => 'required|string|max:255',
            'email_pemesan' => 'required|email',
            'no_telepon' => 'required|string',
            'kamar_id' => 'required|exists:kamar,id',
            'tgl_checkin' => 'required|date',
            'tgl_checkout' => 'required|date|after:tgl_checkin',
            'jumlah_tamu' => 'required|integer|min:1',
            'total_harga' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
            'status' => 'required|in:pending,waiting_payment,paid,confirmed,checked-in,checked-out,cancelled,completed'
        ]);

        try {
            // Jika kamar berubah, update status kamar
            if ($reservasi->kamar_id != $validated['kamar_id']) {
                // Kembalikan kamar lama ke available jika bukan checked-in/checked-out
                if (!in_array($reservasi->status, ['checked-in', 'checked-out'])) {
                    Kamar::where('id', $reservasi->kamar_id)->update(['status' => 'available']);
                }
                // Update kamar baru ke reserved
                Kamar::where('id', $validated['kamar_id'])->update(['status' => 'reserved']);
            }

            $reservasi->update($validated);

            return redirect()->route('admin.reservasi.index')
                ->with('success', 'Reservasi berhasil diupdate');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengupdate reservasi: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Bulk actions untuk multiple reservasi
     */
    public function bulkActionReservasi(Request $request)
    {
        $validated = $request->validate([
            'reservasi_ids' => 'required|array',
            'reservasi_ids.*' => 'exists:reservasi,id',
            'action' => 'required|in:confirm,checkin,checkout,cancel,delete'
        ]);

        try {
            $reservasis = Reservasi::whereIn('id', $validated['reservasi_ids'])->get();
            $successCount = 0;
            $errorCount = 0;

            foreach ($reservasis as $reservasi) {
                try {
                    switch ($validated['action']) {
                        case 'confirm':
                            if ($reservasi->status === 'paid') {
                                $reservasi->update(['status' => 'confirmed']);
                                $successCount++;
                            } else {
                                $errorCount++;
                            }
                            break;

                        case 'checkin':
                            if ($reservasi->status === 'confirmed') {
                                $reservasi->update(['status' => 'checked-in']);
                                // Update status kamar jadi occupied
                                Kamar::where('id', $reservasi->kamar_id)->update(['status' => 'occupied']);
                                $successCount++;
                            } else {
                                $errorCount++;
                            }
                            break;

                        case 'checkout':
                            if ($reservasi->status === 'checked-in') {
                                $reservasi->update(['status' => 'checked-out']);
                                // Update status kamar jadi available
                                Kamar::where('id', $reservasi->kamar_id)->update(['status' => 'available']);
                                $successCount++;
                            } else {
                                $errorCount++;
                            }
                            break;

                        case 'cancel':
                            if (!in_array($reservasi->status, ['checked-out', 'cancelled', 'completed'])) {
                                $reservasi->update(['status' => 'cancelled']);
                                // Kembalikan kamar ke available
                                if (in_array($reservasi->status, ['confirmed', 'paid'])) {
                                    Kamar::where('id', $reservasi->kamar_id)->update(['status' => 'available']);
                                }
                                $successCount++;
                            } else {
                                $errorCount++;
                            }
                            break;

                        case 'delete':
                            if (in_array($reservasi->status, ['cancelled', 'pending', 'waiting_payment'])) {
                                $reservasi->delete();
                                $successCount++;
                            } else {
                                $errorCount++;
                            }
                            break;
                    }
                } catch (\Exception $e) {
                    $errorCount++;
                }
            }

            $message = "Berhasil memproses {$successCount} reservasi";
            if ($errorCount > 0) {
                $message .= ", {$errorCount} gagal diproses";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'success_count' => $successCount,
                'error_count' => $errorCount
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses bulk action: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export reservasi ke Excel
     */
    public function exportReservasi()
    {
        return Excel::download(new ReservasiExport, 'reservasi-' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Print invoice reservasi
     */
    public function printInvoice(Reservasi $reservasi)
    {
        $reservasi->load(['pelanggan', 'kamar', 'pembayaran']);

        return view('admin.reservasi.invoice', compact('reservasi'));
    }

    /**
     * Calculate total harga berdasarkan kamar dan durasi
     */
    public function calculateTotalHarga(Request $request)
    {
        $validated = $request->validate([
            'kamar_id' => 'required|exists:kamar,id',
            'tgl_checkin' => 'required|date',
            'tgl_checkout' => 'required|date|after:tgl_checkin'
        ]);

        try {
            $kamar = Kamar::findOrFail($validated['kamar_id']);
            $checkin = Carbon::parse($validated['tgl_checkin']);
            $checkout = Carbon::parse($validated['tgl_checkout']);
            $duration = $checkout->diffInDays($checkin);

            $totalHarga = $kamar->harga_per_malam * $duration;

            return response()->json([
                'success' => true,
                'total_harga' => $totalHarga,
                'duration' => $duration,
                'harga_per_malam' => $kamar->harga_per_malam
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghitung total harga: ' . $e->getMessage()
            ], 500);
        }
    }
}

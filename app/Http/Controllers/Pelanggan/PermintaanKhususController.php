<?php

namespace App\Http\Controllers\Pelanggan; // ✅ Huruf besar "Pelanggan" biar PSR-4 valid

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PermintaanKhusus;
use App\Models\Reservasi;

class PermintaanKhususController extends Controller
{
    /**
     * 🔹 Tampilkan semua permintaan khusus pelanggan
     */
    public function index()
    {
        $user = Auth::user();

        $permintaanKhusus = PermintaanKhusus::whereHas('reservasi.user', function ($query) use ($user) {
                $query->where('id', $user->id);
            })
            ->with(['reservasi.kamar'])
            ->latest()
            ->get();

        return view('pelanggan.permintaan-khusus.index', compact('permintaanKhusus'));
    }

    /**
     * 🔹 Form membuat permintaan khusus baru
     */
    public function create()
    {
        $user = Auth::user();

        // Ambil reservasi aktif milik user
        $reservasiAktif = Reservasi::where('id_pelanggan', $user->id)
            ->whereIn('status', ['unpaid', 'pending', 'confirmed'])
            ->with('kamar')
            ->get();

        return view('pelanggan.permintaan-khusus.create', compact('reservasiAktif'));
    }

    /**
     * 🔹 Simpan permintaan khusus baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'reservasi_id' => 'required|exists:reservasis,id',
            'jenis_permintaan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'prioritas' => 'required|in:rendah,normal,tinggi',
        ]);

        try {
            $user = Auth::user();

            // Pastikan reservasi milik user
            $reservasi = Reservasi::where('id', $request->reservasi_id)
                ->where('id_pelanggan', $user->id)
                ->firstOrFail();

            PermintaanKhusus::create([
                'reservasi_id' => $reservasi->id,
                'jenis_permintaan' => $request->jenis_permintaan,
                'deskripsi' => $request->deskripsi,
                'prioritas' => $request->prioritas,
                'status' => 'pending',
                'tanggal_permintaan' => now(),
            ]);

            return redirect()->route('pelanggan.permintaan-khusus.index')
                ->with('success', 'Permintaan khusus berhasil diajukan.');

        } catch (\Exception $e) {
            \Log::error('PermintaanKhusus@store Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengajukan permintaan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * 🔹 Tampilkan detail permintaan
     */
    public function show($id)
    {
        $user = Auth::user();

        $permintaan = PermintaanKhusus::where('id', $id)
            ->whereHas('reservasi.user', function ($query) use ($user) {
                $query->where('id', $user->id);
            })
            ->with(['reservasi.kamar'])
            ->firstOrFail();

        return view('pelanggan.permintaan-khusus.show', compact('permintaan'));
    }

    /**
     * 🔹 Form edit permintaan (hanya jika pending)
     */
    public function edit($id)
    {
        $user = Auth::user();

        $permintaan = PermintaanKhusus::where('id', $id)
            ->whereHas('reservasi.user', function ($query) use ($user) {
                $query->where('id', $user->id);
            })
            ->where('status', 'pending')
            ->firstOrFail();

        $reservasiAktif = Reservasi::where('id_pelanggan', $user->id)
            ->whereIn('status', ['unpaid', 'pending', 'confirmed'])
            ->with('kamar')
            ->get();

        return view('pelanggan.permintaan-khusus.edit', compact('permintaan', 'reservasiAktif'));
    }

    /**
     * 🔹 Update permintaan (jika masih pending)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_permintaan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'prioritas' => 'required|in:rendah,normal,tinggi',
        ]);

        try {
            $user = Auth::user();

            $permintaan = PermintaanKhusus::where('id', $id)
                ->whereHas('reservasi.user', function ($query) use ($user) {
                    $query->where('id', $user->id);
                })
                ->where('status', 'pending')
                ->firstOrFail();

            $permintaan->update([
                'jenis_permintaan' => $request->jenis_permintaan,
                'deskripsi' => $request->deskripsi,
                'prioritas' => $request->prioritas,
            ]);

            return redirect()->route('pelanggan.permintaan-khusus.index')
                ->with('success', 'Permintaan khusus berhasil diperbarui.');

        } catch (\Exception $e) {
            \Log::error('PermintaanKhusus@update Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal memperbarui permintaan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * 🔹 Hapus permintaan (hanya jika pending)
     */
    public function destroy($id)
    {
        try {
            $user = Auth::user();

            $permintaan = PermintaanKhusus::where('id', $id)
                ->whereHas('reservasi.user', function ($query) use ($user) {
                    $query->where('id', $user->id);
                })
                ->where('status', 'pending')
                ->firstOrFail();

            $permintaan->delete();

            return redirect()->route('pelanggan.permintaan-khusus.index')
                ->with('success', 'Permintaan khusus berhasil dihapus.');

        } catch (\Exception $e) {
            \Log::error('PermintaanKhusus@destroy Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal menghapus permintaan: ' . $e->getMessage());
        }
    }

    /**
     * 🔹 Batalkan permintaan (ubah status jadi cancelled)
     */
    public function cancel($id)
    {
        try {
            $user = Auth::user();

            $permintaan = PermintaanKhusus::where('id', $id)
                ->whereHas('reservasi.user', function ($query) use ($user) {
                    $query->where('id', $user->id);
                })
                ->where('status', 'pending')
                ->firstOrFail();

            $permintaan->update([
                'status' => 'cancelled',
                'catatan' => 'Dibatalkan oleh pelanggan',
            ]);

            return redirect()->route('pelanggan.permintaan-khusus.index')
                ->with('success', 'Permintaan khusus berhasil dibatalkan.');

        } catch (\Exception $e) {
            \Log::error('PermintaanKhusus@cancel Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal membatalkan permintaan: ' . $e->getMessage());
        }
    }
}

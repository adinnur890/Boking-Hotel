<?php

namespace App\Http\Controllers\Pelanggan; // ✅ Gunakan huruf besar "Pelanggan" biar PSR-4 valid

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Hotel;
use App\Models\TipeKamar;
use App\Models\Fasilitas;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KamarController extends Controller
{
    /**
     * 🔹 List semua kamar yang tersedia untuk pelanggan
     */
    public function listForCustomer(Request $request)
    {
        $kamars = Kamar::with(['tipeKamar', 'hotel'])->where('status', 'tersedia')->get();
        return view('pelanggan.kamar', compact('kamars'));
    }

    /**
     * 🔹 Pilih kamar berdasarkan hotel
     */
    public function pilihKamar(Request $request)
    {
        try {
            $request->validate([
                'hotel_id' => 'required|exists:hotels,id',
                'checkin'  => 'required|date|after:yesterday',
                'checkout' => 'required|date|after:checkin',
                'dewasa'   => 'required|integer|min:1|max:10',
                'anak'     => 'required|integer|min:0|max:10',
            ]);

            $hotel = Hotel::findOrFail($request->hotel_id);

            $checkin = Carbon::parse($request->checkin);
            $checkout = Carbon::parse($request->checkout);
            $days = $checkout->diffInDays($checkin);
            $days = $days > 0 ? $days : 1;

            $tipeKamar = TipeKamar::whereHas('kamars', fn($q) =>
                $q->where('hotel_id', $hotel->id)
            )->get();

            $kamars = Kamar::where('hotel_id', $hotel->id)
                ->where('status', 'tersedia')
                ->with(['tipeKamar.fasilitas'])
                ->orderBy('tipe_kamar_id')
                ->orderBy('harga')
                ->get();

            return view('pelanggan.pilih-kamar', compact(
                'hotel', 'kamars', 'tipeKamar', 'checkin', 'checkout', 'days'
            ) + [
                'dewasa' => $request->dewasa,
                'anak' => $request->anak,
            ]);

        } catch (\Exception $e) {
            \Log::error('KamarController@pilihKamar Error: ' . $e->getMessage());
            return redirect()->route('hotel.detail', ['id' => $request->hotel_id])
                ->with('error', 'Terjadi kesalahan saat memuat kamar.');
        }
    }

    /**
     * 🔹 Tampilkan detail kamar tertentu untuk pelanggan
     */
    public function showForCustomer($id)
    {
        try {
            $kamar = Kamar::where('status', 'tersedia')->findOrFail($id);

            $params = $this->getSearchParams(request());

            return view('pelanggan.kamar-detail', array_merge($params, [
                'kamar' => $kamar,
                'total_harga' => $kamar->harga * $params['days'],
            ]));

        } catch (\Exception $e) {
            \Log::error('KamarController@showForCustomer Error: ' . $e->getMessage());
            return redirect()->route('pelanggan.kamar')
                ->with('error', 'Kamar tidak ditemukan atau sedang tidak tersedia.');
        }
    }

    // =======================================================
    // 🔧 PRIVATE HELPER METHODS
    // =======================================================

    /**
     * Ambil parameter pencarian dari request
     */
    private function getSearchParams(Request $request)
    {
        $checkin = $request->get('checkin', date('Y-m-d'));
        $checkout = $request->get('checkout', date('Y-m-d', strtotime('+1 day')));

        if ($checkout <= $checkin) {
            $checkout = date('Y-m-d', strtotime($checkin . ' +1 day'));
        }

        $days = Carbon::parse($checkout)->diffInDays(Carbon::parse($checkin));
        $days = $days > 0 ? $days : 1;

        return [
            'checkin' => $checkin,
            'checkout' => $checkout,
            'dewasa' => $request->get('dewasa', 2),
            'anak' => $request->get('anak', 0),
            'days' => $days,
        ];
    }

    /**
     * Cek ketersediaan kamar berdasarkan rentang tanggal
     */
    private function isKamarAvailable(Kamar $kamar, string $checkin, string $checkout): bool
    {
        try {
            $conflict = Reservasi::where('id_kamar', $kamar->id)
                ->where(function ($query) use ($checkin, $checkout) {
                    $query->whereBetween('tgl_checkin', [$checkin, $checkout])
                        ->orWhereBetween('tgl_checkout', [$checkin, $checkout])
                        ->orWhere(function ($q) use ($checkin, $checkout) {
                            $q->where('tgl_checkin', '<=', $checkin)
                              ->where('tgl_checkout', '>=', $checkout);
                        });
                })
                ->whereIn('status', ['unpaid', 'pending', 'confirmed', 'checked_in'])
                ->exists();

            return !$conflict;
        } catch (\Exception $e) {
            \Log::warning('isKamarAvailable error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Fallback view jika error
     */
    private function fallbackView(Request $request)
    {
        $params = $this->getSearchParams($request);

        return view('pelanggan.kamar', array_merge($params, [
            'kamars' => collect(),
            'tipeKamar' => collect(),
            'fasilitas' => collect(),
            'total_kamar' => 0,
        ]))->with('error', 'Sedang mengalami gangguan. Silakan coba lagi nanti.');
    }
}

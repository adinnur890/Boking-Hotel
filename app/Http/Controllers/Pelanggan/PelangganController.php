<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Reservasi;
use App\Models\Kamar;
use App\Models\Hotel;

class PelangganController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // Coba beberapa query alternatif
        try {
            // Opsi 1: Jika ada relasi pelanggan
            $reservasis = Reservasi::whereHas('pelanggan', function($q) use ($user) {
                $q->where('email', $user->email);
            })->whereIn('status', ['unpaid', 'pending', 'confirmed'])
              ->latest()
              ->get();
        } catch (\Exception $e) {
            // Opsi 2: Jika tidak ada relasi, pakai langsung
            $reservasis = Reservasi::where('email', $user->email)
                ->whereIn('status', ['unpaid', 'pending', 'confirmed'])
                ->latest()
                ->get();
        }

        return view('pelanggan.dashboard', compact('reservasis'));
    }

    public function hotelInfo()
    {
        $hotels = Hotel::with('kamars')->get();
        return view('hotels', compact('hotels'));
    }

    public function riwayat()
    {
        $user = Auth::user();
        // Cari record Pelanggan yang terkait dengan user saat ini
        $pelanggan = \App\Models\Pelanggan::where('user_id', $user->id)->first();

        if ($pelanggan) {
            $reservasis = \App\Models\Reservasi::with(['kamar.hotel'])
                ->where('id_pelanggan', $pelanggan->id)
                ->latest()->get();
        } else {
            $reservasis = \App\Models\Reservasi::with(['kamar.hotel'])
                ->where('email_pemesan', $user->email)
                ->orWhere('email', $user->email)
                ->latest()->get();
        }

        return view('pelanggan.riwayat', compact('reservasis'));
    }

    public function tentang()
    {
        return view('pelanggan.tentang');
    }

    public function kontak()
    {
        return view('pelanggan.kontak');
    }
}

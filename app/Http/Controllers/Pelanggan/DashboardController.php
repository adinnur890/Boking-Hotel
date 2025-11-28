<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Cari record Pelanggan yang sesuai dengan user login (email)
        $pelanggan = \App\Models\Pelanggan::where('email', $user?->email)->first();
        $pelangganId = $pelanggan?->id;

        // Jika tidak ada pelanggan terkait, semua hitungan nol
        if (!$pelangganId) {
            $totalReservasi = 0;
            $reservasiAktif = 0;
            $menungguPembayaran = 0;
            $checkinMendatang = 0;
            $reservasiTerbaru = collect();
        } else {
            $totalReservasi = Reservasi::where('id_pelanggan', $pelangganId)->count();

            $reservasiAktif = Reservasi::where('id_pelanggan', $pelangganId)
                                     ->whereIn('status', ['confirmed', 'checked_in'])
                                     ->count();

            $menungguPembayaran = Reservasi::where('id_pelanggan', $pelangganId)
                                         ->where('status', 'unpaid')
                                         ->count();

            $checkinMendatang = Reservasi::where('id_pelanggan', $pelangganId)
                                       ->where('status', 'confirmed')
                                       ->where('tgl_checkin', '>=', now()->toDateString())
                                       ->count();

            // Reservasi terbaru
            $reservasiTerbaru = Reservasi::with('kamar')
                                       ->where('id_pelanggan', $pelangganId)
                                       ->orderBy('created_at', 'desc')
                                       ->take(5)
                                       ->get();
        }

        return view('pelanggan.dashboard', compact(
            'totalReservasi',
            'reservasiAktif',
            'menungguPembayaran',
            'checkinMendatang',
            'reservasiTerbaru' // ✅ variable ini yang dipakai di view
        ));
    }
}

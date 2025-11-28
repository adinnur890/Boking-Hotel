<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kamar;
use App\Models\Reservasi;
use App\Models\User;
use App\Models\Pembayaran;
use App\Models\Checkin;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        // Kedatangan hari ini (check-in hari ini)
        $kedatanganHariIni = Checkin::whereDate('tgl_checkin', $today)->count();
        
        // Total kamar
        $totalKamar = Kamar::count();
        
        // Kamar terisi (dari reservasi aktif hari ini)
        $kamarTerisi = Reservasi::whereIn('status', ['paid', 'confirmed', 'checked-in'])
            ->whereDate('tgl_checkin', '<=', $today)
            ->whereDate('tgl_checkout', '>=', $today)
            ->distinct('id_kamar')
            ->count('id_kamar');
        
        // Tingkat okupansi
        $tingkatOkupansi = $totalKamar > 0 ? round(($kamarTerisi / $totalKamar) * 100) : 0;
        
        // Pendapatan harian (total semua pembayaran)
        $pendapatanHarian = Reservasi::whereIn('status', ['paid', 'confirmed', 'checked-in', 'completed'])->sum('total_harga');
        
        // Data untuk chart okupansi (7 hari terakhir)
        $okupansiData = [];
        $okupansiLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $kamarTerisiDate = Reservasi::whereIn('status', ['paid', 'confirmed', 'checked-in'])
                ->whereDate('tgl_checkin', '<=', $date)
                ->whereDate('tgl_checkout', '>=', $date)
                ->count();
            $okupansiData[] = $totalKamar > 0 ? round(($kamarTerisiDate / $totalKamar) * 100) : 0;
            $okupansiLabels[] = $date->locale('id')->isoFormat('ddd');
        }
        
        // Data untuk chart pendapatan (7 hari terakhir)
        $pendapatanData = [];
        $pendapatanLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $revenue = Reservasi::whereIn('status', ['paid', 'confirmed', 'checked-in', 'completed'])
                ->whereDate('created_at', $date)
                ->sum('total_harga');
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
}

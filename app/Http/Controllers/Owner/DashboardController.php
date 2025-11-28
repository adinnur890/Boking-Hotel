<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
  use Illuminate\Support\Facades\DB;
use App\Models\Reservasi;
use App\Models\Kamar;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Revenue - dari reservasi yang sudah lunas
        $totalRevenue = Reservasi::whereIn('status', ['paid', 'confirmed', 'checked-in', 'completed'])
            ->sum('total_harga');

        $todayRevenue = Reservasi::whereIn('status', ['paid', 'confirmed', 'checked-in', 'completed'])
            ->whereDate('created_at', today())
            ->sum('total_harga');

        $monthRevenue = Reservasi::whereIn('status', ['paid', 'confirmed', 'checked-in', 'completed'])
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_harga');

        // Occupancy Rate
        $totalRooms = Kamar::count();
        $occupiedRooms = Reservasi::whereIn('status', ['paid', 'confirmed', 'checked-in'])
            ->whereDate('tgl_checkin', '<=', today())
            ->whereDate('tgl_checkout', '>=', today())
            ->distinct('id_kamar')
            ->count('id_kamar');
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 2) : 0;

        // Today Check-ins
        $todayCheckins = DB::table('reservasis')->whereDate('tgl_checkin', today())->count();

        // Room Status
        $roomStatus = [
            'tersedia' => Kamar::where('status', 'tersedia')->count(),
            'terisi' => Kamar::where('status', 'terisi')->count(),
            'dipesan' => Kamar::where('status', 'dipesan')->count(),
            'maintenance' => Kamar::where('status', 'maintenance')->count()
        ];

        // Revenue Trend (7 days) - dari reservasi
        $revenueTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $revenue = Reservasi::whereIn('status', ['paid', 'confirmed', 'checked-in', 'completed'])
                ->whereDate('created_at', $date)
                ->sum('total_harga');
            $revenueTrend[] = [
                'date' => $date->format('d M'),
                'revenue' => $revenue
            ];
        }

        // Revenue Breakdown - dari reservasi bulan ini
        $monthlyReservasi = Reservasi::whereIn('status', ['paid', 'confirmed', 'checked-in', 'completed'])
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->get();

        $roomRevenue = $monthlyReservasi->sum('subtotal') ?: $monthlyReservasi->sum('total_harga');
        $additionalRevenue = $monthlyReservasi->sum('pajak') + $monthlyReservasi->sum('biaya_admin');

        // Top Performing Rooms - dari reservasi
            $topRooms = Reservasi::whereIn('reservasis.status', ['paid', 'confirmed', 'checked-in', 'completed'])
            ->join('kamars', 'reservasis.id_kamar', '=', 'kamars.id')
            ->select('kamars.no_kamar', DB::raw('SUM(reservasis.total_harga) as revenue'), DB::raw('COUNT(*) as bookings'))
            ->groupBy('kamars.id', 'kamars.no_kamar')
            ->orderBy('revenue', 'desc')
            ->limit(5)
            ->get();

        // Staff Activity
        $staffCount = User::whereIn('role', ['admin', 'resepsionis'])->count();

        return view('owner.dashboard', compact(
            'totalRevenue',
            'todayRevenue',
            'monthRevenue',
            'occupancyRate',
            'todayCheckins',
            'roomStatus',
            'revenueTrend',
            'roomRevenue',
            'additionalRevenue',
            'topRooms',
            'staffCount'
        ));
    }

    public function financialReport(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDay()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        // Revenue by date range dari reservasi
        $revenue = Reservasi::whereIn('status', ['paid', 'confirmed', 'checked-in', 'completed'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(total_harga) as total, SUM(pajak) as additional')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $totalRevenue = $revenue->sum('total');
        $totalAdditional = $revenue->sum('additional');

        // Room type performance dari reservasi
        $roomTypeRevenue = Reservasi::whereIn('reservasis.status', ['paid', 'confirmed', 'checked-in', 'completed'])
            ->join('kamars', 'reservasis.id_kamar', '=', 'kamars.id')
            ->leftJoin('tipe_kamars', 'kamars.tipe_kamar_id', '=', 'tipe_kamars.id')
            ->whereBetween('reservasis.created_at', [$startDate, $endDate])
            ->selectRaw('COALESCE(tipe_kamars.nama_tipe, "Standard") as tipe, COUNT(*) as bookings, SUM(reservasis.total_harga) as revenue')
            ->groupBy('tipe_kamars.id', 'tipe_kamars.nama_tipe')
            ->get();

        return view('owner.financial-report', compact(
            'revenue',
            'totalRevenue',
            'totalAdditional',
            'roomTypeRevenue',
            'startDate',
            'endDate'
        ));
    }

    public function occupancyReport(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(6)->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $roomType = $request->input('room_type', '');

        // Parse dates
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        // Filter by room type if specified
        $roomQuery = Kamar::query();
        if ($roomType) {
            $roomQuery->whereHas('tipeKamar', function($q) use ($roomType) {
                $q->where('nama_tipe', $roomType);
            });
        }
        $filteredRoomIds = $roomQuery->pluck('id')->toArray();

        // Total rooms based on filter
        $totalRooms = $roomType && !empty($filteredRoomIds) ? count($filteredRoomIds) : Kamar::count();

        // Current room status
        $roomStatusQuery = Kamar::query();
        if ($roomType && !empty($filteredRoomIds)) {
            $roomStatusQuery->whereIn('id', $filteredRoomIds);
        }

        $roomStatus = [
            'tersedia' => (clone $roomStatusQuery)->where('status', 'tersedia')->count(),
            'terisi' => (clone $roomStatusQuery)->where('status', 'terisi')->count(),
            'dipesan' => (clone $roomStatusQuery)->where('status', 'dipesan')->count(),
            'maintenance' => (clone $roomStatusQuery)->where('status', 'maintenance')->count()
        ];

        // Calculate average occupancy rate for the period
        $totalOccupancyRate = 0;
        $daysCount = 0;
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $query = DB::table('reservasis')
                ->whereIn('status', ['paid', 'confirmed', 'checked_in'])
                ->where('tgl_checkin', '<=', $date->toDateString())
                ->where('tgl_checkout', '>', $date->toDateString());

            if ($roomType && !empty($filteredRoomIds)) {
                $query->whereIn('id_kamar', $filteredRoomIds);
            }

            $occupied = $query->count();
            $totalOccupancyRate += $totalRooms > 0 ? ($occupied / $totalRooms) * 100 : 0;
            $daysCount++;
        }
        $occupancyRate = $daysCount > 0 ? round($totalOccupancyRate / $daysCount, 2) : 0;

        // Daily occupancy data
        $dailyOccupancy = [];

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            // Kamar terisi jika: checkin <= tanggal DAN checkout > tanggal
            // Contoh: checkin 25 Nov, checkout 26 Nov -> terisi di 25 Nov, kosong di 26 Nov
            $query = DB::table('reservasis')
                ->whereIn('status', ['paid', 'confirmed', 'checked_in'])
                ->where('tgl_checkin', '<=', $date->toDateString())
                ->where('tgl_checkout', '>', $date->toDateString());

            if ($roomType && !empty($filteredRoomIds)) {
                $query->whereIn('id_kamar', $filteredRoomIds);
            }

            $occupied = $query->count();

            $available = $totalRooms - $occupied;
            $rate = $totalRooms > 0 ? round(($occupied / $totalRooms) * 100, 2) : 0;

            $dailyOccupancy[] = [
                'date' => $date->toDateString(),
                'total' => $totalRooms,
                'occupied' => $occupied,
                'available' => $available,
                'rate' => $rate
            ];
        }

        // Room type occupancy
        $roomTypeQuery = DB::table('kamars')
            ->leftJoin('tipe_kamars', 'kamars.tipe_kamar_id', '=', 'tipe_kamars.id')
            ->select(
                DB::raw('COALESCE(tipe_kamars.nama_tipe, "Standard") as tipe'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN kamars.status = "terisi" THEN 1 ELSE 0 END) as occupied')
            );

        if ($roomType) {
            $roomTypeQuery->where('tipe_kamars.nama_tipe', $roomType);
        }

        $roomTypeOccupancy = $roomTypeQuery
            ->groupBy('tipe_kamars.id', 'tipe_kamars.nama_tipe')
            ->get()
            ->map(function($item) {
                $item->rate = $item->total > 0 ? round(($item->occupied / $item->total) * 100, 2) : 0;
                return $item;
            });

        return view('owner.laporan-occupancy', compact(
            'totalRooms',
            'roomStatus',
            'occupancyRate',
            'dailyOccupancy',
            'roomTypeOccupancy',
            'startDate',
            'endDate',
            'roomType'
        ));
    }

    public function staffManagement()
    {
        $staff = User::whereIn('role', ['admin', 'resepsionis'])
            ->select('id', 'name', 'email', 'role', 'created_at', 'updated_at')
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        // Staff activity stats
        $adminCount = User::where('role', 'admin')->count();
        $resepsionisCount = User::where('role', 'resepsionis')->count();

        return view('owner.staff-management', compact('staff', 'adminCount', 'resepsionisCount'));
    }

    public function exportReport(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDay()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $format = $request->input('format', 'pdf');

        $data = Reservasi::whereIn('reservasis.status', ['paid', 'confirmed', 'checked-in', 'completed'])
            ->join('kamars', 'reservasis.id_kamar', '=', 'kamars.id')
            ->whereBetween('reservasis.created_at', [$startDate, $endDate])
            ->select(
                'reservasis.created_at',
                'reservasis.kode_booking',
                'kamars.no_kamar',
                'reservasis.total_harga as total_bill',
                DB::raw('(reservasis.pajak + reservasis.biaya_admin) as additional_charges')
            )
            ->orderBy('reservasis.created_at', 'desc')
            ->get();

        if ($format === 'excel') {
            return $this->exportToExcel($data, $startDate, $endDate);
        }

        return $this->exportToPdf($data, $startDate, $endDate);
    }

    private function exportToExcel($data, $startDate, $endDate)
    {
        $filename = "laporan_keuangan_{$startDate}_sampai_{$endDate}.csv";

        header('Content-Type: text/csv; charset=utf-8');
        header("Content-Disposition: attachment; filename={$filename}");

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
        fputcsv($output, ['Tanggal', 'Kode Booking', 'No Kamar', 'Total Tagihan', 'Biaya Tambahan']);

        foreach ($data as $row) {
            fputcsv($output, [
                Carbon::parse($row->created_at)->format('d/m/Y H:i'),
                $row->kode_booking,
                $row->no_kamar,
                $row->total_bill,
                $row->additional_charges
            ]);
        }

        fclose($output);
        exit;
    }

    private function exportToPdf($data, $startDate, $endDate)
    {
        return view('owner.report-pdf', compact('data', 'startDate', 'endDate'));
    }

    public function getReservasiDetail($id)
    {
        $reservasi = Reservasi::with('kamar')->findOrFail($id);
        return response()->json($reservasi);
    }
}

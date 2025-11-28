<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Guest;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FinancialReportExport;
use App\Exports\OccupancyReportExport;
use App\Exports\GuestReportExport;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function parseRange($range, $defaultStart, $defaultEnd)
    {
        if ($range && strpos($range, ' to ') !== false) {
            [$start, $end] = explode(' to ', $range);
            return [trim($start), trim($end)];
        }
        return [$defaultStart, $defaultEnd];
    }

    public function financial(Request $request)
    {
        [$start, $end] = $this->parseRange($request->range, now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString());
        $bookings = Booking::whereBetween('check_in', [$start, $end])->get();
        $totalRevenue = $bookings->sum('total_price');
        $byPayment = $bookings->groupBy('payment_method')->map->sum('total_price');
        // Period comparison
        $prevStart = date('Y-m-d', strtotime($start . ' -' . (strtotime($end) - strtotime($start) + 1) . ' days'));
        $prevEnd = date('Y-m-d', strtotime($start . ' -1 day'));
        $prevRevenue = Booking::whereBetween('check_in', [$prevStart, $prevEnd])->sum('total_price');
        $revenueChange = $prevRevenue ? round((($totalRevenue - $prevRevenue) / $prevRevenue) * 100, 1) : null;
        return view('reports.financial', compact('bookings','totalRevenue','byPayment','start','end','prevRevenue','revenueChange'));
    }

    public function exportFinancial(Request $request)
    {
        $export = \App\Exports\FinancialReportExport::fromRequest($request);
        return \Maatwebsite\Excel\Facades\Excel::download($export, 'financial_report.xlsx');
    }

    public function occupancy(Request $request)
    {
        [$start, $end] = $this->parseRange($request->range, now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString());
        $days = \Carbon\Carbon::parse($start)->diffInDays(\Carbon\Carbon::parse($end)) + 1;
        $rooms = Kamar::count();
        $occupancyData = [];
        for ($i = 0; $i < $days; $i++) {
            $date = \Carbon\Carbon::parse($start)->addDays($i)->toDateString();
            $occupied = Booking::where('check_in', '<=', $date)->where('check_out', '>=', $date)->count();
            $occupancyData[] = [
                'date' => $date,
                'rate' => $rooms ? round($occupied/$rooms*100,1) : 0
            ];
        }
        // Period comparison
        $prevStart = date('Y-m-d', strtotime($start . ' -' . $days . ' days'));
        $prevEnd = date('Y-m-d', strtotime($start . ' -1 day'));
        $prevData = [];
        for ($i = 0; $i < $days; $i++) {
            $date = \Carbon\Carbon::parse($prevStart)->addDays($i)->toDateString();
            $occupied = Booking::where('check_in', '<=', $date)->where('check_out', '>=', $date)->count();
            $prevData[] = [
                'date' => $date,
                'rate' => $rooms ? round($occupied/$rooms*100,1) : 0
            ];
        }
        return view('reports.occupancy', compact('occupancyData','start','end','prevData'));
    }

    public function exportOccupancy(Request $request)
    {
        $export = \App\Exports\OccupancyReportExport::fromRequest($request);
        return \Maatwebsite\Excel\Facades\Excel::download($export, 'occupancy_report.xlsx');
    }

    public function guests(Request $request)
    {
        [$start, $end] = $this->parseRange($request->range, now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString());
        $guests = Guest::with(['bookings' => function($q) use ($start, $end) {
            $q->whereBetween('check_in', [$start, $end]);
        }])->withCount(['bookings' => function($q) use ($start, $end) {
            $q->whereBetween('check_in', [$start, $end]);
        }])->orderByDesc('bookings_count')->paginate(20);
        return view('reports.guests', compact('guests','start','end'));
    }

    public function exportGuests(Request $request)
    {
        return Excel::download(new GuestReportExport(), 'guest_report_'.now()->toDateString().'.xlsx');
    }

    public function invoicePdf($bookingId)
    {
        $booking = \App\Models\Booking::with(['guest','kamar'])->findOrFail($bookingId);
        $pdf = Pdf::loadView('reports.invoice', compact('booking'));
        return $pdf->download('invoice_'.$booking->id.'.pdf');
    }
}

<?php
namespace App\Exports;

use App\Models\Booking;
use App\Models\Kamar;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OccupancyReportExport implements FromArray, WithHeadings
{
    protected $start;
    protected $end;
    public function __construct($start, $end)
    {
        $this->start = $start;
        $this->end = $end;
    }
    public static function fromRequest($request)
    {
        $range = $request->range;
        if ($range && strpos($range, ' to ') !== false) {
            [$start, $end] = explode(' to ', $range);
        } else {
            $start = $request->start ?? now()->startOfMonth()->toDateString();
            $end = $request->end ?? now()->endOfMonth()->toDateString();
        }
        return new static(trim($start), trim($end));
    }
    public function array(): array
    {
        $days = Carbon::parse($this->start)->diffInDays(Carbon::parse($this->end)) + 1;
        $rooms = Kamar::count();
        $data = [];
        for ($i = 0; $i < $days; $i++) {
            $date = Carbon::parse($this->start)->addDays($i)->toDateString();
            $occupied = Booking::where('check_in', '<=', $date)->where('check_out', '>=', $date)->count();
            $rate = $rooms ? round($occupied/$rooms*100,1) : 0;
            $data[] = [$date, $rate];
        }
        return $data;
    }
    public function headings(): array
    {
        return ['Date', 'Occupancy Rate (%)'];
    }
}

<?php
namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class FinancialReportExport implements FromCollection, WithHeadings, WithMapping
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
    public function collection()
    {
        return Booking::whereBetween('check_in', [$this->start, $this->end])->get();
    }
    public function map($row): array
    {
        return [
            $row->id,
            $row->guest->nama ?? '-',
            $row->kamar->no_kamar ?? '-',
            $row->check_in,
            $row->check_out,
            ucfirst($row->payment_method),
            $row->total_price
        ];
    }
    public function headings(): array
    {
        return ['Booking ID', 'Guest', 'Room', 'Check-in', 'Check-out', 'Payment', 'Total'];
    }
}

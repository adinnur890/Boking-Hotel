<?php
namespace App\Exports;

use App\Models\Guest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class GuestReportExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Guest::withCount('bookings')->get();
    }
    public function map($row): array
    {
        return [
            $row->nama,
            $row->email,
            $row->phone,
            $row->bookings_count,
            $row->loyalty_points ?? 0
        ];
    }
    public function headings(): array
    {
        return ['Name', 'Email', 'Phone', 'Bookings', 'Loyalty Points'];
    }
}

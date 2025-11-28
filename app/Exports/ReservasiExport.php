<?php

namespace App\Exports;

use App\Models\Reservasi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReservasiExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * Ambil semua data reservasi untuk diekspor
     */
    public function collection()
    {
        return Reservasi::with(['pelanggan', 'kamar'])
            ->orderBy('tgl_reservasi', 'desc')
            ->get();
    }

    /**
     * Mapping setiap baris data reservasi ke kolom Excel
     */
    public function map($reservasi): array
    {
        return [
            $reservasi->id,
            $reservasi->kode_booking,
            $reservasi->pelanggan ? $reservasi->pelanggan->nama : '-',
            $reservasi->kamar ? $reservasi->kamar->nama : '-',
            $reservasi->tgl_checkin,
            $reservasi->tgl_checkout,
            $reservasi->jumlah_tamu,
            $reservasi->total_harga,
            $reservasi->status,
            $reservasi->metode_pembayaran,
            $reservasi->created_at,
        ];
    }

    /**
     * Judul kolom Excel
     */
    public function headings(): array
    {
        return [
            'ID',
            'Kode Booking',
            'Nama Pelanggan',
            'Nama Kamar',
            'Checkin',
            'Checkout',
            'Jumlah Tamu',
            'Total Harga',
            'Status',
            'Metode Pembayaran',
            'Tanggal Reservasi',
        ];
    }
}

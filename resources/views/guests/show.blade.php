@extends('layouts.app')
@section('content')
<div class="p-6 max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-2">Guest Profile</h1>
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <div class="mb-2"><span class="font-semibold">Name:</span> {{ $guest->nama }}</div>
        <div class="mb-2"><span class="font-semibold">Email:</span> {{ $guest->email }}</div>
        <div class="mb-2"><span class="font-semibold">Phone:</span> {{ $guest->phone }}</div>
        <div class="mb-2"><span class="font-semibold">Identity:</span> {{ $guest->identity_number }}</div>
        <div class="mb-2"><span class="font-semibold">Loyalty Points:</span> {{ $guest->loyalty_points ?? 0 }}</div>
        <div class="mb-2"><span class="font-semibold">Preferences:</span> {{ $guest->preferences ?? '-' }}</div>
        <div class="mb-2"><span class="font-semibold">Special Notes:</span> {{ $guest->special_notes ?? '-' }}</div>
    </div>
    <h2 class="text-xl font-bold mb-2">Booking History</h2>
    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2">Booking ID</th>
                    <th class="px-4 py-2">Room</th>
                    <th class="px-4 py-2">Check-in</th>
                    <th class="px-4 py-2">Check-out</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($guest->bookings as $b)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $b->id }}</td>
                    <td class="px-4 py-2">{{ $b->kamar->no_kamar ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $b->check_in }}</td>
                    <td class="px-4 py-2">{{ $b->check_out }}</td>
                    <td class="px-4 py-2">{{ ucfirst($b->status) }}</td>
                    <td class="px-4 py-2">Rp {{ number_format($b->total_price,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

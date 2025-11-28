@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Room Rates Management</h1>
    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
    @endif
    <form method="POST" action="{{ route('settings.rates.update') }}">
        @csrf
        <table class="min-w-full text-sm bg-white rounded-xl shadow">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2">Room</th>
                    <th class="px-4 py-2">Current Rate</th>
                    <th class="px-4 py-2">New Rate</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kamars as $k)
                <tr class="border-b">
                    <td class="px-4 py-2">{{ $k->no_kamar }}</td>
                    <td class="px-4 py-2">Rp {{ number_format($k->harga,0,',','.') }}</td>
                    <td class="px-4 py-2">
                        <input type="number" name="rates[{{ $k->id }}]" value="{{ $k->harga }}" class="border rounded px-2 py-1 w-32">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <button type="submit" class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded">Update Rates</button>
    </form>
</div>
@endsection

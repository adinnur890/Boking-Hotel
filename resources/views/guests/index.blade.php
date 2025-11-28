@extends('layouts.app')
@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Guest List</h1>
        <a href="#" onclick="openGuestModal()" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Add Guest</a>
    </div>
    <form method="GET" class="mb-4 flex flex-wrap gap-2 items-end">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email, phone" class="border rounded px-3 py-2 text-sm">
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Search</button>
    </form>
    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Phone</th>
                    <th class="px-4 py-2">Identity</th>
                    <th class="px-4 py-2">Loyalty Points</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($guests as $g)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2 font-semibold"><a href="{{ route('guests.show', $g->id) }}" class="text-indigo-600 hover:underline">{{ $g->nama }}</a></td>
                    <td class="px-4 py-2">{{ $g->email }}</td>
                    <td class="px-4 py-2">{{ $g->phone }}</td>
                    <td class="px-4 py-2">{{ $g->identity_number }}</td>
                    <td class="px-4 py-2">{{ $g->loyalty_points ?? 0 }}</td>
                    <td class="px-4 py-2 flex gap-2">
                        <button onclick="openEditGuestModal({{ $g->id }})" class="text-green-600 hover:underline">Edit</button>
                        <button onclick="deleteGuest({{ $g->id }})" class="text-red-600 hover:underline">Delete</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        @if($guests->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div>
                @if($guests->onFirstPage())
                    <span class="text-secondary">Previous</span>
                @else
                    <a href="{{ $guests->previousPageUrl() }}" class="text-primary">Previous</a>
                @endif
            </div>
            <div class="text-sm text-muted">
                Page {{ $guests->currentPage() }} of {{ $guests->lastPage() }}
            </div>
            <div>
                @if($guests->hasMorePages())
                    <a href="{{ $guests->nextPageUrl() }}" class="text-primary">Next</a>
                @else
                    <span class="text-secondary">Next</span>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
<!-- Modal Add/Edit Guest (to be implemented) -->
@endsection

@extends('layouts.app')
@section('content')
<div class="max-w-xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Hotel Profile Settings</h1>
    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
    @endif
    <form method="POST" enctype="multipart/form-data" action="{{ route('settings.hotel.update') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block mb-1 font-semibold">Hotel Name</label>
            <input type="text" name="name" value="{{ $profile['name'] }}" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1 font-semibold">Contact Info</label>
            <input type="text" name="contact" value="{{ $profile['contact'] }}" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1 font-semibold">Address</label>
            <input type="text" name="address" value="{{ $profile['address'] }}" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block mb-1 font-semibold">Logo</label>
            <input type="file" name="logo" class="block">
            @if($profile['logo'])
                <img src="{{ Storage::url($profile['logo']) }}" alt="Logo" class="h-16 mt-2">
            @endif
        </div>
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Save</button>
    </form>
</div>
@endsection

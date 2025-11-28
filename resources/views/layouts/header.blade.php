@php
    $user = auth()->user();
    $roleNames = [
        'admin' => 'Admin',
        'resepsionis' => 'Resepsionis',
        'owner' => 'Owner',
        'pelanggan' => 'Pelanggan'
    ];
    $roleName = $roleNames[$user->role] ?? 'User';
    $initial = strtoupper(substr($roleName, 0, 1));
@endphp

<header class="bg-white shadow-sm p-4 flex justify-between items-center">
    <h2 class="text-lg font-semibold">Dashboard {{ $roleName }}</h2>
    <div class="flex items-center gap-4">
        <span class="text-gray-700">{{ $user->name }}</span>
        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white">
            {{ $initial }}
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="ml-4 text-red-600 hover:text-red-800">Logout</button>
        </form>
    </div>
</header>

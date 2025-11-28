<div class="w-64 bg-white shadow-lg min-h-screen fixed">
    <div class="p-6 border-b">
        <h1 class="text-xl font-bold text-blue-800">AUGUSTA HOTEL</h1>
        <p class="text-sm text-gray-600">Resepsionis System</p>
    </div>
    <nav class="mt-6">
        <a href="{{ route('resepsionis.dashboard') }}" class="block py-3 px-6 {{ request()->routeIs('resepsionis.dashboard') ? 'bg-blue-50 text-blue-700 font-semibold border-r-4 border-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            📊 Dashboard
        </a>
        <a href="{{ route('resepsionis.reservasi.index') }}" class="block py-3 px-6 {{ request()->routeIs('resepsionis.reservasi.*') ? 'bg-blue-50 text-blue-700 font-semibold border-r-4 border-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            📅 Reservasi
        </a>
        <a href="{{ route('resepsionis.reservasi.create') }}" class="block py-3 px-6 text-gray-700 hover:bg-gray-100">
            ➕ Buat Reservasi
        </a>
    </nav>
</div>

<div class="w-64 bg-white shadow-lg min-h-screen fixed top-0 left-0 z-50">
    <div class="p-6">
        <h1 class="text-xl font-bold text-blue-800">AUGUSTA HOTEL</h1>
        <p class="text-sm text-gray-600">Owner System</p>
    </div>
    <nav class="mt-6">
        <a href="{{ route('owner.dashboard') }}" class="block py-3 px-6 no-underline {{ request()->routeIs('owner.dashboard') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
            📊 Dashboard
        </a>
        <a href="{{ route('owner.laporan-keuangan') }}" class="block py-3 px-6 no-underline {{ request()->routeIs('owner.laporan-keuangan') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
            💰 Laporan Keuangan
        </a>
        <a href="{{ route('owner.laporan-occupancy') }}" class="block py-3 px-6 no-underline {{ request()->routeIs('owner.laporan-occupancy') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
            📈 Laporan Occupancy
        </a>
        <a href="{{ route('owner.reservasi') }}" class="block py-3 px-6 no-underline {{ request()->routeIs('owner.reservasi') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
            📋 Reservasi
        </a>
        <a href="{{ route('owner.statistik') }}" class="block py-3 px-6 no-underline {{ request()->routeIs('owner.statistik') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
            📊 Statistik
        </a>
    </nav>
</div>

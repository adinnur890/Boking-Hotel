<!-- Sidebar -->
<div class="w-64 bg-white shadow-lg min-h-screen fixed">
    <div class="p-6 border-b">
        <h1 class="text-xl font-bold text-blue-800">AUGUSTA HOTEL</h1>
        <p class="text-sm text-gray-600">Admin System</p>
    </div>
    <nav class="mt-6">
        <a href="/admin/dashboard" class="block py-3 px-6 bg-blue-50 text-blue-700 font-semibold border-r-4 border-blue-700">📊 Dashboard</a>
        <a href="/admin/rooms" class="block py-3 px-6 text-gray-700 hover:bg-gray-100">🛏️ Kelola Kamar</a>
        <a href="/admin/guests" class="block py-3 px-6 text-gray-700 hover:bg-gray-100">👥 Kelola Pelanggan</a>
        <a href="{{ route('admin.resepsionis.index') }}" class="block py-3 px-6 text-gray-700 hover:bg-gray-100">👨‍💼 Kelola Resepsionis</a>
    </nav>
</div>

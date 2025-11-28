<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Hotel Management System')</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <!-- Authentication Check -->
    @auth
        @php
            $role = auth()->user()->role;
            $needsSidebar = in_array($role, ['admin', 'resepsionis', 'owner']);
        @endphp
        
        <!-- Sidebar untuk Admin, Resepsionis, Owner -->
        @if($needsSidebar)
            @if($role === 'admin')
                @include('layouts.admin-sidebar')
            @elseif($role === 'resepsionis')
                @include('layouts.resepsionis-sidebar')
            @elseif($role === 'owner')
                @include('layouts.owner-sidebar')
            @endif
        @endif
        
        <!-- Main Content -->
        <div class="{{ $needsSidebar ? 'ml-0 md:ml-64' : '' }}">
            @include('layouts.header')
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    @else
        <!-- Guest Layout (Login Page) -->
        <main>
            @yield('content')
        </main>
    @endauth
    <!-- Scripts -->
    @yield('scripts')
</body>
</html>

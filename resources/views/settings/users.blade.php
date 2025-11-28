@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">User Management</h1>
    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
    @endif
    <form method="POST" action="{{ route('settings.users.store') }}" class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-2 items-end">
        @csrf
        <input type="text" name="name" placeholder="Name" class="border rounded px-3 py-2" required>
        <input type="email" name="email" placeholder="Email" class="border rounded px-3 py-2" required>
        <input type="password" name="password" placeholder="Password" class="border rounded px-3 py-2" required>
        <select name="role" class="border rounded px-3 py-2">
            <option value="staff">Staff</option>
            <option value="admin">Admin</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Add User</button>
    </form>
    <table class="min-w-full text-sm bg-white rounded-xl shadow">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2">Name</th>
                <th class="px-4 py-2">Email</th>
                <th class="px-4 py-2">Role</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
            <tr class="border-b">
                <td class="px-4 py-2">{{ $u->name }}</td>
                <td class="px-4 py-2">{{ $u->email }}</td>
                <td class="px-4 py-2">{{ ucfirst($u->role) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

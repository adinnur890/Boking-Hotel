@extends('layouts.app')

@section('title', 'Detail Tamu')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Tamu</h1>
        <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Nama</th>
                    <td>{{ $guest->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $guest->email }}</td>
                </tr>
                <tr>
                    <th>Telepon</th>
                    <td>{{ $guest->phone }}</td>
                </tr>
                <tr>
                    <th>No Identitas</th>
                    <td>{{ $guest->identity_number }}</td>
                </tr>
                <tr>
                    <th>Loyalty Points</th>
                    <td>{{ $guest->loyalty_points }}</td>
                </tr>
            </table>
            <a href="{{ route('admin.guests.edit', $guest->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection

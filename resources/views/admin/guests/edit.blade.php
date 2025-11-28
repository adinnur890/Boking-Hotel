@extends('layouts.app')

@section('title', 'Edit Tamu')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Tamu</h1>
        <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
    <div class="card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('admin.guests.update', $guest->id) }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-6">
                    <label class="form-label">Nama *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $guest->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $guest->email) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Telepon *</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $guest->phone) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">No Identitas *</label>
                    <input type="text" name="identity_number" class="form-control" value="{{ old('identity_number', $guest->identity_number) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Loyalty Points</label>
                    <input type="number" name="loyalty_points" class="form-control" value="{{ old('loyalty_points', $guest->loyalty_points) }}" min="0">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Update Tamu</button>
                    <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

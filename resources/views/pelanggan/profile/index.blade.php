<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | Augusta Hotels</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .profile-header {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            padding: 40px;
            text-align: center;
            border-radius: 12px 12px 0 0;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 5px solid white;
            object-fit: cover;
            margin-bottom: 15px;
        }
        .info-label {
            font-weight: 600;
            color: #64748b;
            font-size: 0.875rem;
        }
        .info-value {
            font-size: 1rem;
            color: #1e293b;
        }
    </style>
</head>
<body>

<div class="container" style="margin-top: 40px; margin-bottom: 40px;">
    <div class="card mx-auto" style="max-width: 800px;">
        <div class="profile-header">
            <img src="{{ auth()->user()->foto ? asset(auth()->user()->foto) : 'https://via.placeholder.com/120' }}" 
                 alt="Foto Profil" 
                 class="profile-avatar">
            <h3 class="mb-1">{{ auth()->user()->name }}</h3>
            <p class="mb-0"><i class="bi bi-envelope me-2"></i>{{ auth()->user()->email }}</p>
        </div>
        
        <div class="card-body p-4">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="info-label">Nama Lengkap</div>
                    <div class="info-value">{{ auth()->user()->name }}</div>
                </div>
                <div class="col-md-6">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ auth()->user()->email }}</div>
                </div>
                <div class="col-md-6">
                    <div class="info-label">Nomor Telepon</div>
                    <div class="info-value">
                        {{ auth()->user()->no_telepon ?? '-' }}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-label">Role</div>
                    <div class="info-value">
                        <span class="badge bg-primary">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                </div>
                @php
                    $pelanggan = App\Models\Pelanggan::where('user_id', auth()->user()->id)->first();
                @endphp
                @if($pelanggan)
                <div class="col-12">
                    <div class="info-label">Alamat</div>
                    <div class="info-value">{{ $pelanggan->alamat ?? '-' }}</div>
                </div>
                @endif
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ url('/') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
                <a href="{{ route('pelanggan.profile.edit') }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-2"></i>Edit Profil
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

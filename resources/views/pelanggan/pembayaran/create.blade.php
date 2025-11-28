@extends('layouts.pelanggan')

@section('title', 'Form Pembayaran - Augusta Hotels')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        font-family: 'Segoe UI', Arial, sans-serif;
        min-height: 100vh;
    }
    .custom-card {
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        background: #fff;
        overflow: hidden;
        margin-bottom: 32px;
    }
    .custom-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        padding: 30px;
        border-radius: 20px 20px 0 0;
    }
    .custom-header h4 {
        font-weight: 700;
        letter-spacing: 0.5px;
        font-size: 1.5rem;
        margin-bottom: 0;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .custom-card-body {
        padding: 35px 30px;
    }
    .custom-info, .custom-warning {
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 25px;
        font-size: 0.95rem;
        border: none;
    }
    .custom-info {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        box-shadow: 0 4px 15px rgba(33, 150, 243, 0.1);
    }
    .custom-warning {
        background: linear-gradient(135deg, #fff9c4 0%, #fff59d 100%);
        box-shadow: 0 4px 15px rgba(255, 235, 59, 0.1);
    }
    .custom-btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 700;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        padding: 15px 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .custom-btn-primary:hover {
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.6);
        transform: translateY(-3px);
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }
    .custom-btn-outline {
        border-radius: 7px;
        font-weight: 500;
        font-size: 1rem;
        padding: 10px 0;
    }
    .custom-img {
        max-width: 200px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(25, 118, 210, 0.10);
        margin-bottom: 8px;
    }
    .form-label {
        font-weight: 700;
        margin-bottom: 8px;
        color: #667eea;
        font-size: 1rem;
    }
    .form-select, .form-control {
        border-radius: 10px;
        font-size: 1rem;
        padding: 12px 15px;
        margin-bottom: 8px;
        border: 2px solid #e0e7ff;
        transition: all 0.3s ease;
    }
    .form-select:focus, .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    .form-text {
        font-size: 0.95rem;
        color: #757575;
        margin-bottom: 0;
    }
    .fw-bold {
        font-weight: 700 !important;
    }
    .mb-3 {
        margin-bottom: 18px !important;
    }
    @media (max-width: 768px) {
        .custom-card-body {
            padding: 12px;
        }
        .custom-header {
            padding: 12px;
        }
        .custom-img {
            max-width: 100%;
        }
    }
</style>
<div class="container d-flex justify-content-center align-items-start" style="min-height: 100vh; padding-top: 40px; padding-bottom: 40px;">
    <div class="w-100 d-flex justify-content-center">
        <div class="col-lg-7 col-md-9 col-12 mx-auto">
            <div class="custom-card mx-auto" style="max-width: 520px; margin-top:0;">
                <div class="custom-header">
                    <h4 class="mb-0">
                        <i class="fas fa-credit-card me-2"></i>Form Pembayaran
                    </h4>
                </div>
                <div class="custom-card-body">
                    {{-- Alert Error --}}
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Info Reservasi --}}
                    <div class="custom-info p-3 mb-4" style="background:#e3f2fd;border:1px solid #90caf9; border-radius:12px;">
                        <h6 class="fw-bold mb-3 d-flex align-items-center" style="color:#1976d2;">
                            <i class="fas fa-receipt me-2"></i>Detail Reservasi
                        </h6>
                        <div class="d-flex flex-row align-items-center flex-wrap flex-md-nowrap">
                            @php
                                $defaultImages = [
                                    'standard' => 'https://i.pinimg.com/736x/f4/7d/e2/f47de2bd5d0c29ddb930c07704b551c7.jpg',
                                    'deluxe' => 'https://i.pinimg.com/1200x/4c/7a/68/4c7a68d94a811cc5251cae3388a50185.jpg',
                                    'premium' => 'https://i.pinimg.com/736x/d6/ce/7f/d6ce7f5256d7e8fd188ee367737cfa45.jpg',
                                ];
                                $roomType = strtolower($reservasi->kamar->tipeKamar->nama_tipe ?? 'standard');
                                $defaultImage = $defaultImages[$roomType] ?? $defaultImages['standard'];
                                $imgSrc = $defaultImage;
                                if (!empty($reservasi->kamar->gambar)) {
                                    if (Str::startsWith($reservasi->kamar->gambar, ['http://', 'https://'])) {
                                        $imgSrc = $reservasi->kamar->gambar;
                                    } else {
                                        $imgSrc = asset('storage/' . $reservasi->kamar->gambar);
                                    }
                                }
                            @endphp
                            <div class="shrink-0 text-center" style="width:120px;">
                                <img src="{{ $imgSrc }}"
                                     alt="Gambar Kamar"
                                     class="custom-img img-fluid"
                                     style="object-fit:cover;max-width:100%;height:100px;border-radius:8px;box-shadow:0 2px 8px rgba(25,118,210,0.10);background:#fff;">
                            </div>
                            <div class="grow ps-3 mt-3 mt-md-0" style="text-align:left;">
                                <div class="mb-1"><span class="fw-bold" style="color:#1976d2;">Kode Booking:</span> <span style="color:#1976d2;">{{ $reservasi->kode_booking }}</span></div>
                                <div class="mb-1"><span class="fw-bold" style="color:#222;">Kamar:</span> <span style="color:#333;">{{ $reservasi->kamar->nama_kamar ?? 'N/A' }}</span></div>
                                <div class="mb-1"><span class="fw-bold" style="color:#222;">Check-in:</span> <span style="color:#333;">{{ $reservasi->tgl_checkin->format('d M Y') }}</span></div>
                                <div class="mb-1"><span class="fw-bold" style="color:#222;">Check-out:</span> <span style="color:#333;">{{ $reservasi->tgl_checkout->format('d M Y') }}</span></div>
                                <div class="mb-0"><span class="fw-bold" style="color:#222;">Total:</span> <span style="color:#1976d2;font-size:1.1em;font-weight:600">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</span></div>
                            </div>
                        </div>
                    </div>

                    {{-- Form Pembayaran --}}
                    <form action="{{ route('pelanggan.pembayaran.store', $reservasi->id) }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf

                        {{-- Metode Pembayaran --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Metode Pembayaran <span class="text-danger">*</span>
                            </label>
                            <select name="metode_pembayaran" class="form-select" required>
                                <option value="">Pilih Metode Pembayaran</option>
                                <option value="transfer_bank" {{ old('metode_pembayaran') == 'transfer_bank' ? 'selected' : '' }}>
                                    Transfer Bank
                                </option>
                                <option value="credit_card" {{ old('metode_pembayaran') == 'credit_card' ? 'selected' : '' }}>
                                    Kartu Kredit
                                </option>
                                <!-- QRIS option removed -->
                            </select>
                        </div>

                        {{-- Atas Nama Pengirim --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Atas Nama Pengirim <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama_pengirim" class="form-control" value="{{ old('nama_pengirim', Auth::user()->name ?? '') }}" required placeholder="Masukkan nama pengirim sesuai rekening atau akun pembayaran">
                        </div>

                        {{-- Bukti Pembayaran --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Upload Bukti Pembayaran <span class="text-danger">*</span>
                            </label>
                            <input type="file"
                                   name="bukti_pembayaran"
                                   class="form-control"
                                   accept="image/*"
                                   {{ old('bukti_pembayaran') ? '' : 'required' }}>
                            <div class="form-text">
                                Format: JPG, PNG, JPEG. Maksimal 2MB. (Upload akan disimpan tapi tidak disimpan di database)
                            </div>
                        </div>

                        {{-- Info Catatan --}}
                        <div class="custom-info" style="background:#e3f2fd; border:1px solid #90caf9; color:#1e293b;">
                            <i class="fas fa-info-circle me-2" style="color:#1976d2;"></i>
                            <strong style="color:#1976d2;">Catatan:</strong> <span style="color:#1e293b;">Data pengirim akan dicatat otomatis dari akun Anda.</span>
                        </div>

                        {{-- Informasi Rekening Tujuan --}}
                        <div class="custom-warning" style="background:#fffde7; border:1px solid #ffe082; color:#7c5e00;">
                            <h6 class="fw-bold mb-2" style="color:#b08900;">
                                <i class="fas fa-info-circle me-2" style="color:#b08900;"></i>Informasi Pembayaran
                            </h6>
                            <p class="mb-1" style="color:#7c5e00;"><strong>Rekening Tujuan:</strong></p>
                            <ul class="mb-0" style="color:#7c5e00;">
                                <li><b>BCA:</b> 1234567890 a.n. Augusta Hotels</li>
                                <li><b>BNI:</b> 0987654321 a.n. Augusta Hotels</li>
                                <li><b>Mandiri:</b> 1122334455 a.n. Augusta Hotels</li>
                            </ul>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="d-grid gap-2">
                            <button type="submit" class="custom-btn-primary btn btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Pembayaran
                            </button>
                            <a href="{{ route('pelanggan.reservasi.invoice', $reservasi->id) }}" class="btn btn-outline-info custom-btn-outline me-2" target="_blank">
                                <i class="fas fa-print me-2"></i>Cetak Invoice
                            </a>
                            <a href="{{ route('pelanggan.reservasi.konfirmasi', $reservasi->id) }}"
                               class="btn btn-outline-secondary custom-btn-outline">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    // Temporary debug: intercept form submit and send via fetch so we can see JSON errors or redirects.
    (function(){
        try {
            const form = document.querySelector('form[action][method="POST"]');
            if (!form) return;

            form.addEventListener('submit', async function(e){
                // Prevent normal navigation to capture server response
                e.preventDefault();
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) submitBtn.disabled = true;

                const fd = new FormData(form);

                try {
                    const resp = await fetch(form.action, {
                        method: 'POST',
                        body: fd,
                        credentials: 'same-origin',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            // Accept JSON to let Laravel return JSON validation errors
                            'Accept': 'application/json'
                        },
                        redirect: 'follow'
                    });

                    // If server redirected, follow in browser
                    if (resp.redirected) {
                        window.location.href = resp.url;
                        return;
                    }

                    // Try parse JSON (validation errors or other data)
                    const contentType = resp.headers.get('content-type') || '';
                    if (contentType.indexOf('application/json') !== -1) {
                        const data = await resp.json();
                        console.log('Pembayaran response JSON:', data);
                        if (resp.status === 422) {
                            // Show validation errors
                            const messages = [];
                            if (data.errors) {
                                for (const k in data.errors) {
                                    messages.push(...data.errors[k]);
                                }
                            }
                            alert('Validasi gagal:\n' + messages.join('\n'));
                        } else if (data.message) {
                            alert(data.message);
                        } else {
                            alert('Response JSON received, lihat console.');
                        }
                    } else {
                        // Fallback: show text response
                        const text = await resp.text();
                        console.log('Pembayaran response text:', text);
                        alert('Server response (see console).');
                    }
                } catch (err) {
                    console.error('Fetch error:', err);
                    alert('Network error saat mengirim pembayaran. Cek console.');
                } finally {
                    if (submitBtn) submitBtn.disabled = false;
                }
            });
        } catch (e) {
            console.error('Debug submit hook error', e);
        }
    })();
</script>
@endsection

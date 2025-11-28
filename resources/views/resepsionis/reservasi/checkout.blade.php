@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Check-out Reservasi #{{ $reservasi->kode_booking }}</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Data Tamu</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td width="150">Nama</td>
                                    <td>: {{ $reservasi->nama_pemesan }}</td>
                                </tr>
                                <tr>
                                    <td>Kamar</td>
                                    <td>: {{ $reservasi->kamar->no_kamar ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td>: <span class="badge badge-info">{{ $reservasi->status }}</span></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Ringkasan Pembayaran</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td width="150">Subtotal</td>
                                    <td>: Rp {{ number_format($reservasi->subtotal ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td>Pajak</td>
                                    <td>: Rp {{ number_format($reservasi->pajak ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td>Biaya Admin</td>
                                    <td>: Rp {{ number_format($reservasi->biaya_admin ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Total</strong></td>
                                    <td><strong>: Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form id="checkoutForm" action="{{ route('resepsionis.reservasi.checkout.process', $reservasi->id) }}" method="POST" class="mt-4">
                        @csrf
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Biaya Tambahan (Rp)</label>
                                <input type="number" name="additional_charges" id="additional_charges" class="form-control" value="0" min="0" step="1000">
                                <small class="text-muted">Room service, minibar, laundry, dll</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Total Tagihan</label>
                                <input type="text" id="total_bill_display" class="form-control" value="Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}" readonly>
                                <small class="text-muted">Akan ditambah biaya tambahan</small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Catatan Kerusakan (Opsional)</label>
                            <textarea name="damage_notes" class="form-control" rows="3" placeholder="Catat jika ada kerusakan atau kehilangan barang di kamar"></textarea>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Pastikan tamu sudah menyelesaikan pembayaran.
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" id="checkoutBtn" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-out-alt"></i> Konfirmasi Check-out
                            </button>
                            <a href="{{ route('resepsionis.reservasi.show', $reservasi->id) }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const additionalChargesInput = document.getElementById('additional_charges');
    const totalBillDisplay = document.getElementById('total_bill_display');
    const baseAmount = {{ $reservasi->total_harga }};
    const checkoutBtn = document.getElementById('checkoutBtn');
    const checkoutForm = document.getElementById('checkoutForm');
    
    // Update total when additional charges change
    additionalChargesInput.addEventListener('input', function() {
        const additional = parseInt(this.value) || 0;
        const total = baseAmount + additional;
        totalBillDisplay.value = 'Rp ' + total.toLocaleString('id-ID');
    });
    
    // Handle form submission
    checkoutForm.addEventListener('submit', function(e) {
        checkoutBtn.disabled = true;
        checkoutBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        
        // Allow form to submit normally
        return true;
    });
    
    // Debug logging
    console.log('Checkout form initialized');
    console.log('Form action:', checkoutForm.action);
    console.log('Base amount:', baseAmount);
});
</script>
@endsection

@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <div class="container-fluid px-4">
        {{-- Header --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800">
                            <i class="fas fa-calendar-alt me-2"></i>
                            Manajemen Booking
                        </h1>
                        <p class="text-muted">Kelola semua reservasi dan status booking</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Statistics Cards --}}
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Booking</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $reservasis->total() }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Booking Aktif</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $reservasis->whereIn('status', ['confirmed', 'checked-in'])->count() }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Menunggu Konfirmasi</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $reservasis->where('status', 'paid')->count() }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                    Dibatalkan</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $reservasis->where('status', 'cancelled')->count() }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Booking Table --}}
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-table me-2"></i>
                            Daftar Booking
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="bookingTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Kode Booking</th>
                                        <th>Nama Tamu</th>
                                        <th>Check-in / Check-out</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Data will be loaded via AJAX --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal for Action Confirmation --}}
<div class="modal fade" id="actionModal" tabindex="-1" role="dialog" aria-labelledby="actionModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="actionModalLabel">Konfirmasi Aksi</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="actionMessage">Apakah Anda yakin ingin melanjutkan aksi ini?</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                <button class="btn btn-primary" type="button" id="confirmAction">Konfirmasi</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<style>
.status-badge {
    padding: 0.375rem 0.75rem;
    border-radius: 0.375rem;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.status-pending {
    background-color: #fff3cd;
    color: #856404;
}

.status-confirmed {
    background-color: #d1ecf1;
    color: #0c5460;
}

.status-checked-in {
    background-color: #d4edda;
    color: #155724;
}

.status-checked-out {
    background-color: #cce5ff;
    color: #004085;
}

.status-cancelled {
    background-color: #f8d7da;
    color: #721c24;
}

.btn-action {
    margin: 0.125rem;
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize DataTable
    const table = $('#bookingTable').DataTable({
        ajax: {
            url: '{{ route("admin.reservasi.data") }}',
            type: 'GET'
        },
        columns: [
            { data: 'kode_booking', orderable: true },
            { data: 'nama_tamu', orderable: false },
            { data: 'checkin_checkout', orderable: false },
            { data: 'status', orderable: true },
            { data: 'aksi', orderable: false, searchable: false }
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json'
        },
        pageLength: 25,
        responsive: true,
        order: [[0, 'desc']]
    });

    // Handle action buttons
    let currentAction = null;
    let currentId = null;

    $(document).on('click', '.btn-confirm', function() {
        currentId = $(this).data('id');
        currentAction = 'confirm';
        $('#actionMessage').text('Apakah Anda yakin ingin mengkonfirmasi booking ini?');
        $('#actionModal').modal('show');
    });

    $(document).on('click', '.btn-checkin', function() {
        currentId = $(this).data('id');
        currentAction = 'checkin';
        $('#actionMessage').text('Apakah Anda yakin ingin check-in tamu ini?');
        $('#actionModal').modal('show');
    });

    $(document).on('click', '.btn-checkout', function() {
        currentId = $(this).data('id');
        currentAction = 'checkout';
        $('#actionMessage').text('Apakah Anda yakin ingin check-out tamu ini?');
        $('#actionModal').modal('show');
    });

    $(document).on('click', '.btn-cancel', function() {
        currentId = $(this).data('id');
        currentAction = 'cancel';
        $('#actionMessage').text('Apakah Anda yakin ingin membatalkan booking ini?');
        $('#actionModal').modal('show');
    });

    // Handle confirmation
    $('#confirmAction').on('click', function() {
        if (!currentAction || !currentId) return;

        $.ajax({
            url: `/admin/reservasi/${currentAction}/${currentId}`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#actionModal').modal('hide');
                table.ajax.reload();

                // Show success message
                toastr.success(response.message || 'Aksi berhasil dilakukan');

                // Reset current action
                currentAction = null;
                currentId = null;
            },
            error: function(xhr) {
                $('#actionModal').modal('hide');

                let message = 'Terjadi kesalahan saat memproses aksi';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    message = xhr.responseJSON.error;
                }

                toastr.error(message);

                // Reset current action
                currentAction = null;
                currentId = null;
            }
        });
    });

    // Reset on modal close
    $('#actionModal').on('hidden.bs.modal', function() {
        currentAction = null;
        currentId = null;
    });
});
</script>
@endpush

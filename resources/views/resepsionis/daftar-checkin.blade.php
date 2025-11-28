<!-- Modal Form Lengkapi Data Tamu -->
<div class="modal fade" id="modalLengkapiDataTamu" tabindex="-1" aria-labelledby="modalLengkapiDataTamuLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formLengkapiDataTamu" autocomplete="off">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLengkapiDataTamuLabel">Lengkapi Data Tamu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" class="form-control" name="nama_lengkap" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No KTP *</label>
                        <input type="text" class="form-control" name="no_ktp" required maxlength="32">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No Telepon *</label>
                        <input type="text" class="form-control" name="no_telepon" required maxlength="32">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat *</label>
                        <textarea class="form-control" name="alamat" rows="2" required maxlength="255"></textarea>
                    </div>
                    <div class="alert alert-danger d-none" id="alertDataTamu"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan &amp; Check-in</button>
                </div>
            </form>
        </div>
    </div>
</div>
// Modal & AJAX untuk lengkapi data tamu
const modalDataTamu = new bootstrap.Modal(document.getElementById('modalLengkapiDataTamu'));
let reservasiIdDataTamu = null;
function showLengkapiDataTamu(id) {
    reservasiIdDataTamu = id;
    fetch(`/resepsionis/reservasi/${id}/lengkapi-data-tamu`)
      .then(res => res.json())
      .then(data => {
        document.querySelector('#formLengkapiDataTamu [name=nama_lengkap]').value = data.nama_lengkap || '';
        document.querySelector('#formLengkapiDataTamu [name=no_ktp]').value = data.no_ktp || '';
        document.querySelector('#formLengkapiDataTamu [name=no_telepon]').value = data.no_telepon || '';
        document.querySelector('#formLengkapiDataTamu [name=email]').value = data.email || '';
        document.querySelector('#formLengkapiDataTamu [name=alamat]').value = data.alamat || '';
        document.getElementById('alertDataTamu').classList.add('d-none');
        modalDataTamu.show();
      });
}

document.getElementById('formLengkapiDataTamu').onsubmit = function(e) {
    e.preventDefault();
    const form = this;
    const data = Object.fromEntries(new FormData(form));
    fetch(`/resepsionis/reservasi/${reservasiIdDataTamu}/update-data-tamu`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        },
        body: new URLSearchParams(data)
    })
    .then(res => res.json())
    .then(resp => {
        if (resp.status === 'success') {
            modalDataTamu.hide();
            // Lanjutkan check-in cepat setelah data tersimpan
            setTimeout(() => {
                document.querySelector(`.btn-checkin-cepat[data-id='${reservasiIdDataTamu}']`).click();
            }, 400);
        } else {
            document.getElementById('alertDataTamu').textContent = resp.message || 'Gagal menyimpan data.';
            document.getElementById('alertDataTamu').classList.remove('d-none');
        }
    })
    .catch(() => {
        document.getElementById('alertDataTamu').textContent = 'Terjadi kesalahan.';
        document.getElementById('alertDataTamu').classList.remove('d-none');
    });
};
@extends('layouts.app')

@section('title', 'Daftar Check-in')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Daftar Check-in</h2>

    <!-- Tampilkan pesan error/success -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-success text-white">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>Daftar Reservasi Siap Check-in
            </h5>
        </div>
        <div class="card-body">
            @if($reservasis->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Pelanggan</th>
                                <th>Kamar</th>
                                <th>Tanggal Check-in</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservasis as $index => $reservasi)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $reservasi->pelanggan->name ?? $reservasi->pelanggan->nama ?? 'N/A' }}</strong><br>
                                        <small class="text-muted">{{ $reservasi->pelanggan->email ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $reservasi->kamar->no_kamar ?? $reservasi->kamar->nama ?? 'N/A' }}</strong><br>
                                        <small class="text-muted">{{ $reservasi->kamar->tipe_kamar ?? $reservasi->kamar->tipe ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($reservasi->tgl_checkin)->format('d F Y') }}<br>
                                        <small class="text-muted">Check-out: {{ \Carbon\Carbon::parse($reservasi->tgl_checkout)->format('d F Y') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">{{ $reservasi->status }}</span>
                                    </td>
                                    <td>
                                        <button class="btn btn-success btn-sm btn-checkin-cepat" data-id="{{ $reservasi->id }}" data-nama="{{ $reservasi->pelanggan->nama ?? $reservasi->pelanggan->name }}">
                                            <i class="fas fa-sign-in-alt me-1"></i>Check-in Cepat
                                        </button>
                                    <!-- Modal Konfirmasi Check-in -->
                                    <div class="modal fade" id="modalCheckinCepat" tabindex="-1" aria-labelledby="modalCheckinCepatLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalCheckinCepatLabel">Konfirmasi Check-in</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div id="modalCheckinCepatText"></div>
                                                    <div class="text-center d-none" id="checkinCepatLoader">
                                                        <div class="spinner-border text-success" role="status"><span class="visually-hidden">Loading...</span></div>
                                                        <div>Memproses check-in...</div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="button" class="btn btn-success" id="btnKonfirmasiCheckinCepat">Check-in Sekarang</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                    let checkinId = null;
                                    let checkinNama = '';
                                    const modalCheckin = new bootstrap.Modal(document.getElementById('modalCheckinCepat'));

                                    document.querySelectorAll('.btn-checkin-cepat').forEach(btn => {
                                        btn.addEventListener('click', function() {
                                            checkinId = this.getAttribute('data-id');
                                            checkinNama = this.getAttribute('data-nama');
                                            document.getElementById('modalCheckinCepatText').innerHTML = `Check-in untuk <b>${checkinNama}</b>?`;
                                            document.getElementById('checkinCepatLoader').classList.add('d-none');
                                            document.getElementById('btnKonfirmasiCheckinCepat').disabled = false;
                                            modalCheckin.show();
                                        });
                                    });

                                    document.getElementById('btnKonfirmasiCheckinCepat').onclick = function() {
                                        if (!checkinId) return;
                                        this.disabled = true;
                                        document.getElementById('checkinCepatLoader').classList.remove('d-none');
                                        fetch(`/resepsionis/reservasi/${checkinId}/checkin-cepat`, {
                                            method: 'POST',
                                            headers: {
                                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                                'Accept': 'application/json',
                                            },
                                        })
                                        .then(res => res.json())
                                        .then(data => {
                                            if (data.status === 'success') {
                                                window.location.href = data.print_url;
                                            } else if (data.status === 'incomplete') {
                                                showLengkapiDataTamu(checkinId);
                                                modalCheckin.hide();
                                            } else {
                                                alert(data.message || 'Gagal check-in');
                                                modalCheckin.hide();
                                            }
                                        })
                                        .catch(() => {
                                            alert('Terjadi kesalahan.');
                                            modalCheckin.hide();
                                        });
                                    };
                                    </script>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Tidak ada reservasi siap check-in</h5>
                    <p class="text-muted">Semua reservasi sudah di-check-in atau belum ada yang dibayar.</p>
                </div>
            @endif
        </div>
    </div>

    <div class="d-flex gap-2 justify-content-end mt-4">
        <a href="{{ route('resepsionis.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
        </a>
    </div>
</div>

<style>
.card {
    border-radius: 10px;
}
.card-header {
    border-radius: 10px 10px 0 0 !important;
}
.table th {
    vertical-align: middle;
}
.table td {
    vertical-align: middle;
}
.badge {
    font-size: 0.8em;
    padding: 0.5em 0.75em;
}
.alert {
    border: none;
    border-radius: 8px;
}
</style>
@endsection

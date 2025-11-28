@extends('layouts.app')
@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-gray-700">Daftar Kamar</h1>
        <button onclick="openAddModal()" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Tambah Kamar</button>
    </div>
    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Nomor Kamar</th>
                    <th class="px-4 py-2 text-left">Tipe</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Harga</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kamars as $kamar)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2 font-semibold">{{ $kamar->no_kamar }}</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 rounded text-xs font-semibold bg-blue-100 text-blue-700">
                            {{ $kamar->tipeKamar->nama_tipe ?? '-' }}
                        </span>
                    </td>
                    <td class="px-4 py-2 flex items-center gap-2">
                        <span id="badge-status-{{ $kamar->id }}" class="px-2 py-1 rounded text-xs font-semibold
                            @if($kamar->status=='Tersedia') bg-green-100 text-green-700
                            @elseif($kamar->status=='Terisi') bg-red-100 text-red-700
                            @elseif($kamar->status=='Bersih-bersih') bg-yellow-100 text-yellow-700
                            @elseif($kamar->status=='Perbaikan') bg-gray-100 text-gray-700
                            @else bg-blue-100 text-blue-700 @endif">
                            {{ $kamar->status }}
                        </span>
                        <select onchange="updateRoomStatus({{ $kamar->id }}, this.value)" class="border rounded px-1 py-0.5 text-xs">
                            <option value="Tersedia" @if($kamar->status=='Tersedia') selected @endif>Tersedia</option>
                            <option value="Terisi" @if($kamar->status=='Terisi') selected @endif>Terisi</option>
                            <option value="Bersih-bersih" @if($kamar->status=='Bersih-bersih') selected @endif>Bersih-bersih</option>
                            <option value="Perbaikan" @if($kamar->status=='Perbaikan') selected @endif>Perbaikan</option>
                        </select>
                        <input type="checkbox" class="bulk-status" value="{{ $kamar->id }}">
                    </td>
                    <td class="px-4 py-2">Rp {{ number_format($kamar->harga,0,',','.') }}</td>
                    <td class="px-4 py-2 flex gap-2">
                        <button onclick="openEditModal({{ $kamar->id }})" class="text-green-600 hover:underline">Edit</button>
                        <button onclick="deleteKamar({{ $kamar->id }})" class="text-red-600 hover:underline">Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($kamars->hasPages())
    <div class="flex justify-between items-center mt-4">
        <div>
            @if($kamars->onFirstPage())
                <span class="text-gray-400">Previous</span>
            @else
                <a href="{{ $kamars->previousPageUrl() }}" class="text-blue-600 hover:text-blue-800">Previous</a>
            @endif
        </div>
        <div class="text-sm text-gray-600">
            Page {{ $kamars->currentPage() }} of {{ $kamars->lastPage() }}
        </div>
        <div>
            @if($kamars->hasMorePages())
                <a href="{{ $kamars->nextPageUrl() }}" class="text-blue-600 hover:text-blue-800">Next</a>
            @else
                <span class="text-gray-400">Next</span>
            @endif
        </div>
    </div>
    @endif
    <div class="mt-4 flex items-center gap-2">
        <select id="bulkStatus" class="border rounded px-2 py-1 text-xs">
            <option value="">Bulk Update Status</option>
            <option value="Tersedia">Tersedia</option>
            <option value="Terisi">Terisi</option>
            <option value="Bersih-bersih">Bersih-bersih</option>
            <option value="Perbaikan">Perbaikan</option>
        </select>
        <button onclick="bulkUpdateStatus()" class="px-3 py-1 bg-indigo-600 text-white rounded text-xs">Terapkan</button>
    </div>
</div>

<!-- Modal Add/Edit -->
<div id="kamarModal" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
        <button onclick="closeModal()" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700">&times;</button>
        <h2 id="modalTitle" class="text-xl font-bold mb-4">Tambah Kamar</h2>
        <form id="kamarForm">
            <input type="hidden" name="id" id="kamar_id">
            <div class="mb-3">
                <label class="block mb-1 font-medium">Nomor Kamar</label>
                <input type="text" name="no_kamar" id="no_kamar" class="w-full border rounded px-3 py-2" required placeholder="Cari...">
                <div class="text-red-500 text-xs mt-1" id="err_no_kamar"></div>
            </div>
            <div class="mb-3">
                <label class="block mb-1 font-medium">Tipe Kamar</label>
                <select name="tipe_kamar_id" id="tipe_kamar_id" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Pilih Tipe --</option>
                    @foreach($tipeKamars as $tipe)
                        <option value="{{ $tipe->id }}">{{ $tipe->nama_tipe }}</option>
                    @endforeach
                </select>
                <div class="text-red-500 text-xs mt-1" id="err_tipe_kamar_id"></div>
            </div>
            <div class="mb-3">
                <label class="block mb-1 font-medium">Status</label>
                <select name="status" id="status" class="w-full border rounded px-3 py-2" required>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Terisi">Terisi</option>
                    <option value="Bersih-bersih">Bersih-bersih</option>
                    <option value="Perbaikan">Perbaikan</option>
                </select>
                <div class="text-red-500 text-xs mt-1" id="err_status"></div>
            </div>
            <div class="mb-3">
                <label class="block mb-1 font-medium">Harga</label>
                <input type="number" name="harga" id="harga" class="w-full border rounded px-3 py-2" required>
                <div class="text-red-500 text-xs mt-1" id="err_harga"></div>
            </div>
            <div class="mb-3">
                <label class="block mb-1 font-medium">Fasilitas</label>
                <input type="text" name="fasilitas" id="fasilitas" class="w-full border rounded px-3 py-2">
                <div class="text-red-500 text-xs mt-1" id="err_fasilitas"></div>
            </div>
            <div class="mb-3">
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" class="w-full border rounded px-3 py-2"></textarea>
                <div class="text-red-500 text-xs mt-1" id="err_deskripsi"></div>
            </div>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Simpan</button>
        </form>
    </div>
</div>

<!-- Toast Notification -->
<div id="toast" class="fixed top-5 right-5 bg-green-600 text-white px-4 py-2 rounded shadow-lg z-50 hidden"></div>

<script>
function updateRoomStatus(id, status) {
    fetch(`/admin/rooms/${id}/status`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({status})
    })
    .then(async res => {
        const data = await res.json();
        if (res.ok && data.success) {
            showToast(data.message || 'Status berhasil diupdate!');
            updateBadge(id, status);
        } else {
            let msg = data.message || 'Gagal update status';
            if (data.errors && data.errors.status) {
                msg += ': ' + data.errors.status.join(', ');
            }
            showToast(msg, true);
        }
    })
    .catch(err => {
        showToast('Gagal update status: ' + err, true);
    });
}
function openAddModal() {
    document.getElementById('modalTitle').innerText = 'Tambah Kamar';
    document.getElementById('kamarForm').reset();
    document.getElementById('kamar_id').value = '';
    clearErrors();
    document.getElementById('kamarModal').classList.remove('hidden');
}
function openEditModal(id) {
    fetch(`/admin/rooms/${id}`)
        .then(res => res.json())
        .then(data => {
            document.getElementById('modalTitle').innerText = 'Edit Kamar';
            document.getElementById('kamar_id').value = data.id;
            document.getElementById('no_kamar').value = data.no_kamar;
            document.getElementById('tipe_kamar_id').value = data.tipe_kamar_id;
            document.getElementById('status').value = data.status;
            document.getElementById('harga').value = data.harga;
            document.getElementById('fasilitas').value = data.fasilitas;
            document.getElementById('deskripsi').value = data.deskripsi;
            clearErrors();
            document.getElementById('kamarModal').classList.remove('hidden');
        });
}
function closeModal() {
    document.getElementById('kamarModal').classList.add('hidden');
}
function clearErrors() {
    ['no_kamar','tipe_kamar_id','status','harga','fasilitas','deskripsi'].forEach(f=>{
        document.getElementById('err_'+f).innerText = '';
    });
}
document.getElementById('kamarForm').onsubmit = function(e) {
    e.preventDefault();
    clearErrors();
    const id = document.getElementById('kamar_id').value;
    const url = id ? `/admin/rooms/${id}` : '/admin/rooms';
    const method = id ? 'PUT' : 'POST';
    const formData = new FormData(this);
    fetch(url, {
        method: method,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(async res => {
        if (res.ok) {
            showToast('Room saved successfully!');
            closeModal();
            setTimeout(()=>window.location.reload(), 1000);
        } else {
            const data = await res.json();
            if (data.errors) {
                Object.entries(data.errors).forEach(([f,msg])=>{
                    document.getElementById('err_'+f).innerText = msg[0];
                });
            } else {
                showToast('Failed to save room', true);
            }
        }
    });
};
function deleteKamar(id) {
    if (!confirm('Are you sure you want to delete this room?')) return;
    fetch(`/admin/rooms/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast('Room deleted!');
            setTimeout(()=>window.location.reload(), 1000);
        } else {
            showToast('Failed to delete room', true);
        }
    });
}
function showToast(msg, error=false) {
    const toast = document.getElementById('toast');
    toast.innerText = msg;
    toast.className = `fixed top-5 right-5 px-4 py-2 rounded shadow-lg z-50 ${error ? 'bg-red-600' : 'bg-green-600'} text-white`;
    toast.classList.remove('hidden');
    setTimeout(()=>toast.classList.add('hidden'), 2000);
}
function updateStatus(id, status) {
    fetch(`/admin/rooms/${id}/status`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({status})
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            updateBadge(id, status);
            showToast('Status updated!');
        } else {
            showToast('Failed to update status', true);
        }
    });
}
function updateBadge(id, status) {
    const badge = document.getElementById('badge-status-'+id);
    badge.innerText = status.charAt(0).toUpperCase() + status.slice(1);
    badge.className = 'px-2 py-1 rounded text-xs font-semibold ' +
        (status=='tersedia' ? 'bg-green-100 text-green-700' :
        status=='terisi' ? 'bg-red-100 text-red-700' :
        status=='cleaning' ? 'bg-yellow-100 text-yellow-700' :
        status=='maintenance' ? 'bg-gray-100 text-gray-700' : 'bg-blue-100 text-blue-700');
}
function bulkUpdateStatus() {
    const status = document.getElementById('bulkStatus').value;
    if (!status) return showToast('Pilih status bulk!', true);
    const ids = Array.from(document.querySelectorAll('.bulk-status:checked')).map(cb=>cb.value);
    if (!ids.length) return showToast('Pilih kamar!', true);
    ids.forEach(id => updateStatus(id, status));
    showToast('Bulk status update sent!');
}
</script>
@endsection

@foreach($kamars as $kamar)
<tr>
    <td>{{ $kamar->no_kamar }}</td>
    <td>{{ $kamar->tipeKamar->nama_tipe ?? '-' }}</td>
    <td>
        <select class="form-select form-select-sm status-select"
                onchange="updateRoomStatus({{ $kamar->id }}, this.value)"
                style="width: auto; display: inline-block;">
            <option value="tersedia" {{ $kamar->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="terisi" {{ $kamar->status == 'terisi' ? 'selected' : '' }}>Terisi</option>
            <option value="maintenance" {{ $kamar->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
            <option value="dipesan" {{ $kamar->status == 'dipesan' ? 'selected' : '' }}>Dipesan</option>
        </select>
    </td>
    <td>Rp {{ number_format($kamar->harga, 0, ',', '.') }}</td>
    <td>
        <button class="btn btn-sm btn-warning" onclick="editRoom({{ $kamar->id }})">
            <i class="fas fa-edit"></i>
        </button>
        <button class="btn btn-sm btn-danger" onclick="deleteRoom({{ $kamar->id }})">
            <i class="fas fa-trash"></i>
        </button>
    </td>
</tr>
@endforeach

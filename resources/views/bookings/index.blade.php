@extends('layouts.app')
@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Booking List</h1>
        <button onclick="openBookingModal()" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Add Booking</button>
    </div>
    <form method="GET" class="mb-4 flex flex-wrap gap-2 items-end">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Booking ID, Guest, Room" class="border rounded px-3 py-2 text-sm">
        <select name="status" class="border rounded px-3 py-2 text-sm">
            <option value="">All Status</option>
            <option value="pending" @if(request('status')=='pending') selected @endif>Pending</option>
            <option value="confirmed" @if(request('status')=='confirmed') selected @endif>Confirmed</option>
            <option value="checked-in" @if(request('status')=='checked-in') selected @endif>Checked-in</option>
            <option value="checked-out" @if(request('status')=='checked-out') selected @endif>Checked-out</option>
            <option value="cancelled" @if(request('status')=='cancelled') selected @endif>Cancelled</option>
        </select>
        <input type="date" name="date_start" value="{{ request('date_start') }}" class="border rounded px-3 py-2 text-sm">
        <input type="date" name="date_end" value="{{ request('date_end') }}" class="border rounded px-3 py-2 text-sm">
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Filter</button>
    </form>
    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2">Booking ID</th>
                    <th class="px-4 py-2">Guest Name</th>
                    <th class="px-4 py-2">Room Number</th>
                    <th class="px-4 py-2">Check-in</th>
                    <th class="px-4 py-2">Check-out</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Total Price</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $b)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2 font-semibold">{{ $b->id }}</td>
                    <td class="px-4 py-2">{{ $b->guest->nama ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $b->kamar->no_kamar ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $b->check_in }}</td>
                    <td class="px-4 py-2">{{ $b->check_out }}</td>
                    <td class="px-4 py-2">
                        <span id="badge-status-{{ $b->id }}" class="px-2 py-1 rounded text-xs font-semibold
                            @if($b->status=='pending') bg-gray-100 text-gray-700
                            @elseif($b->status=='confirmed') bg-blue-100 text-blue-700
                            @elseif($b->status=='checked-in') bg-green-100 text-green-700
                            @elseif($b->status=='checked-out') bg-amber-100 text-amber-700
                            @elseif($b->status=='cancelled') bg-red-100 text-red-700
                            @endif">
                            {{ ucfirst($b->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-2">Rp {{ number_format($b->total_price,0,',','.') }}</td>
                    <td class="px-4 py-2 flex gap-2">
                        <a href="#" class="text-indigo-600 hover:underline">View</a>
                        @if($b->status=='pending' || $b->status=='confirmed')
                        <button class="text-green-600 hover:underline" onclick="openCheckinModal({{ $b->id }}, '{{ $b->guest->nama ?? '' }}', '{{ $b->kamar->no_kamar ?? '' }}', '{{ $b->total_price }}')">Check-in</button>
                        @endif
                        @if($b->status=='checked-in')
                        <button class="text-amber-600 hover:underline" onclick="openCheckoutModal({{ $b->id }}, '{{ $b->total_price }}')">Check-out</button>
                        @endif
                        @if($b->status!='cancelled' && $b->status!='checked-out')
                        <button class="text-red-600 hover:underline">Cancel</button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $bookings->appends(request()->query())->links('vendor.pagination.tailwind') }}
    </div>
</div>

<!-- Modal Create Booking -->
<div id="bookingModal" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-xl p-6 relative">
        <button onclick="closeBookingModal()" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700">&times;</button>
        <h2 class="text-xl font-bold mb-4">Create Booking</h2>
        <form id="bookingForm">
            <div class="mb-3">
                <label class="block mb-1 font-medium">Guest</label>
                <input type="text" id="guest_search" class="w-full border rounded px-3 py-2" placeholder="Search guest name/email...">
                <div id="guest_results" class="bg-white border rounded shadow absolute z-50 hidden"></div>
                <input type="hidden" name="guest_id" id="guest_id">
                <button type="button" onclick="showNewGuestForm()" class="text-xs text-indigo-600 mt-1">+ New Guest</button>
                <div id="new_guest_form" class="hidden mt-2">
                    <input type="text" name="guest_nama" placeholder="Name" class="border rounded px-2 py-1 mb-1 w-full">
                    <input type="email" name="guest_email" placeholder="Email" class="border rounded px-2 py-1 mb-1 w-full">
                    <input type="text" name="guest_phone" placeholder="Phone" class="border rounded px-2 py-1 mb-1 w-full">
                    <input type="text" name="guest_identity_number" placeholder="Identity Number" class="border rounded px-2 py-1 mb-1 w-full">
                </div>
            </div>
            <div class="mb-3 flex gap-2">
                <div class="flex-1">
                    <label class="block mb-1 font-medium">Check-in</label>
                    <input type="datetime-local" name="check_in" id="check_in" class="w-full border rounded px-3 py-2" required>
                </div>
                <div class="flex-1">
                    <label class="block mb-1 font-medium">Check-out</label>
                    <input type="datetime-local" name="check_out" id="check_out" class="w-full border rounded px-3 py-2" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="block mb-1 font-medium">Room</label>
                <select name="kamar_id" id="kamar_id" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Select Room --</option>
                </select>
                <div class="text-xs text-gray-500" id="room_avail_note"></div>
            </div>
            <div class="mb-3">
                <label class="block mb-1 font-medium">Special Requests</label>
                <input type="text" name="special_requests" class="w-full border rounded px-3 py-2">
            </div>
            <div class="mb-3">
                <label class="block mb-1 font-medium">Payment Method</label>
                <select name="payment_method" class="w-full border rounded px-3 py-2">
                    <option value="cash">Cash</option>
                    <option value="transfer">Transfer</option>
                    <option value="credit_card">Credit Card</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="block mb-1 font-medium">Total Price</label>
                <input type="text" name="total_price" id="total_price" class="w-full border rounded px-3 py-2 bg-gray-100" readonly>
            </div>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Save Booking</button>
        </form>
    </div>
</div>
<!-- Modal Check-in -->
<div id="checkinModal" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
        <button onclick="closeCheckinModal()" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700">&times;</button>
        <h2 class="text-xl font-bold mb-4">Check-in</h2>
        <form id="checkinForm" enctype="multipart/form-data">
            <input type="hidden" name="booking_id" id="checkin_booking_id">
            <div class="mb-3">
                <label class="block mb-1 font-medium">Guest Name</label>
                <input type="text" id="checkin_guest" class="w-full border rounded px-3 py-2 bg-gray-100" readonly>
            </div>
            <div class="mb-3">
                <label class="block mb-1 font-medium">Room Number</label>
                <input type="text" id="checkin_room" class="w-full border rounded px-3 py-2 bg-gray-100" readonly>
            </div>
            <div class="mb-3">
                <label class="block mb-1 font-medium">Upload KTP/ID</label>
                <input type="file" name="ktp" id="ktp_upload" accept="image/*,.pdf" class="block">
                <div id="ktp_preview" class="mt-2"></div>
            </div>
            <div class="mb-3">
                <label class="block mb-1 font-medium">Payment Summary</label>
                <div id="checkin_payment_summary" class="bg-gray-50 p-2 rounded">Total: <span id="checkin_total"></span></div>
            </div>
            <div class="mb-3 flex items-center gap-2">
                <input type="checkbox" id="payment_confirmed" name="payment_confirmed" value="1" required>
                <label for="payment_confirmed">Payment received & confirmed</label>
            </div>
            <button type="submit" id="checkin_submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Confirm Check-in</button>
        </form>
    </div>
</div>
<!-- Modal Check-out -->
<div id="checkoutModal" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
        <button onclick="closeCheckoutModal()" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700">&times;</button>
        <h2 class="text-xl font-bold mb-4">Check-out</h2>
        <form id="checkoutForm">
            <input type="hidden" name="booking_id" id="checkout_booking_id">
            <div class="mb-3">
                <label class="block mb-1 font-medium">Additional Charges (Rp)</label>
                <input type="number" name="additional_charges" id="additional_charges" class="w-full border rounded px-3 py-2" min="0" value="0">
            </div>
            <div class="mb-3">
                <label class="block mb-1 font-medium">Final Bill</label>
                <div id="checkout_bill" class="bg-gray-50 p-2 rounded"></div>
            </div>
            <div class="mb-3 flex items-center gap-2">
                <input type="checkbox" id="final_payment_confirmed" name="final_payment_confirmed" value="1" required>
                <label for="final_payment_confirmed">Final payment received & confirmed</label>
            </div>
            <button type="submit" id="checkout_submit" class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">Confirm Check-out</button>
            <button type="button" onclick="printInvoice()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded ml-2">Print Invoice</button>
        </form>
    </div>
</div>
<!-- Toast Notification -->
<div id="toast" class="fixed top-5 right-5 bg-green-600 text-white px-4 py-2 rounded shadow-lg z-50 hidden"></div>
<script>
function openBookingModal() {
    document.getElementById('bookingForm').reset();
    document.getElementById('bookingModal').classList.remove('hidden');
    document.getElementById('new_guest_form').classList.add('hidden');
    document.getElementById('guest_id').value = '';
    document.getElementById('guest_search').value = '';
    document.getElementById('guest_results').classList.add('hidden');
    loadAvailableRooms();
}
function closeBookingModal() {
    document.getElementById('bookingModal').classList.add('hidden');
}
function showNewGuestForm() {
    document.getElementById('new_guest_form').classList.toggle('hidden');
}
document.getElementById('guest_search').oninput = function() {
    const q = this.value;
    if (q.length < 2) return document.getElementById('guest_results').classList.add('hidden');
    fetch(`/admin/guests/search?q=`+encodeURIComponent(q))
        .then(res=>res.json())
        .then(data=>{
            let html = '';
            data.forEach(g=>{
                html += `<div class='px-3 py-2 hover:bg-gray-100 cursor-pointer' onclick='selectGuest(${g.id}, "${g.nama}")'>${g.nama} (${g.email})</div>`;
            });
            const results = document.getElementById('guest_results');
            results.innerHTML = html;
            results.classList.remove('hidden');
        });
};
function selectGuest(id, nama) {
    document.getElementById('guest_id').value = id;
    document.getElementById('guest_search').value = nama;
    document.getElementById('guest_results').classList.add('hidden');
}
['check_in','check_out'].forEach(id=>{
    document.getElementById(id).onchange = loadAvailableRooms;
});
function loadAvailableRooms() {
    const check_in = document.getElementById('check_in').value;
    const check_out = document.getElementById('check_out').value;
    if (!check_in || !check_out) return;
    fetch(`/admin/rooms/available?check_in=${encodeURIComponent(check_in)}&check_out=${encodeURIComponent(check_out)}`)
        .then(res=>res.json())
        .then(data=>{
            let html = '<option value="">-- Select Room --</option>';
            data.forEach(r=>{
                html += `<option value='${r.id}' data-price='${r.harga}'>${r.no_kamar} (${r.tipe}) - Rp ${r.harga.toLocaleString()}</option>`;
            });
            document.getElementById('kamar_id').innerHTML = html;
            document.getElementById('room_avail_note').innerText = data.length ? '' : 'No rooms available for selected dates.';
        });
}
document.getElementById('kamar_id').onchange = function() {
    autoCalculatePrice();
};
document.getElementById('check_in').onchange = autoCalculatePrice;
document.getElementById('check_out').onchange = autoCalculatePrice;
function autoCalculatePrice() {
    const room = document.getElementById('kamar_id').selectedOptions[0];
    if (!room) return document.getElementById('total_price').value = '';
    const price = parseInt(room.getAttribute('data-price')) || 0;
    const check_in = new Date(document.getElementById('check_in').value);
    const check_out = new Date(document.getElementById('check_out').value);
    if (!price || !check_in || !check_out || check_out <= check_in) return document.getElementById('total_price').value = '';
    const days = Math.ceil((check_out-check_in)/(1000*60*60*24));
    document.getElementById('total_price').value = 'Rp ' + (price*days).toLocaleString();
}
document.getElementById('bookingForm').onsubmit = function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch('/admin/bookings', {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
        body: formData
    })
    .then(res=>res.json())
    .then(data=>{
        if (data.success) {
            closeBookingModal();
            showToast('Booking created!');
            setTimeout(()=>window.location.reload(), 1000);
        } else {
            showToast('Failed to create booking', true);
        }
    });
};
function openCheckinModal(id, guest, room, total) {
    document.getElementById('checkin_booking_id').value = id;
    document.getElementById('checkin_guest').value = guest;
    document.getElementById('checkin_room').value = room;
    document.getElementById('checkin_total').innerText = 'Rp ' + parseInt(total).toLocaleString();
    document.getElementById('ktp_upload').value = '';
    document.getElementById('ktp_preview').innerHTML = '';
    document.getElementById('payment_confirmed').checked = false;
    document.getElementById('checkinModal').classList.remove('hidden');
}
function closeCheckinModal() {
    document.getElementById('checkinModal').classList.add('hidden');
}
document.getElementById('ktp_upload').onchange = function(e) {
    const file = e.target.files[0];
    if (!file) return document.getElementById('ktp_preview').innerHTML = '';
    if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function(ev) {
            document.getElementById('ktp_preview').innerHTML = `<img src='${ev.target.result}' class='max-h-32 mt-2'>`;
        };
        reader.readAsDataURL(file);
    } else if (file.type === 'application/pdf') {
        document.getElementById('ktp_preview').innerHTML = `<span class='text-xs'>PDF uploaded: ${file.name}</span>`;
    }
};
document.getElementById('checkinForm').onsubmit = function(e) {
    e.preventDefault();
    const id = document.getElementById('checkin_booking_id').value;
    const formData = new FormData(this);
    document.getElementById('checkin_submit').disabled = true;
    fetch(`/admin/bookings/${id}/checkin`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
        body: formData
    })
    .then(res=>res.json())
    .then(data=>{
        document.getElementById('checkin_submit').disabled = false;
        if (data.success) {
            closeCheckinModal();
            updateBookingStatus(id, 'checked-in');
            showToast('Check-in successful!');
            setTimeout(()=>window.location.reload(), 1000);
        } else {
            showToast('Check-in failed', true);
        }
    });
};
function openCheckoutModal(id, total) {
    document.getElementById('checkout_booking_id').value = id;
    document.getElementById('additional_charges').value = 0;
    updateCheckoutBill(total, 0);
    document.getElementById('final_payment_confirmed').checked = false;
    document.getElementById('checkoutModal').classList.remove('hidden');
}
function closeCheckoutModal() {
    document.getElementById('checkoutModal').classList.add('hidden');
}
document.getElementById('additional_charges').oninput = function() {
    const total = document.getElementById('checkout_booking_id').getAttribute('data-total') || 0;
    updateCheckoutBill(total, this.value);
};
function updateCheckoutBill(total, add) {
    total = parseInt(total) || 0;
    add = parseInt(add) || 0;
    const grand = total + add;
    document.getElementById('checkout_bill').innerHTML =
        `<div>Room Charges: Rp ${total.toLocaleString()}</div>`+
        `<div>Additional: Rp ${add.toLocaleString()}</div>`+
        `<div class='font-bold mt-2'>Total: Rp ${grand.toLocaleString()}</div>`;
}
document.getElementById('checkoutForm').onsubmit = function(e) {
    e.preventDefault();
    const id = document.getElementById('checkout_booking_id').value;
    const formData = new FormData(this);
    document.getElementById('checkout_submit').disabled = true;
    fetch(`/admin/bookings/${id}/checkout`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
        body: formData
    })
    .then(res=>res.json())
    .then(data=>{
        document.getElementById('checkout_submit').disabled = false;
        if (data.success) {
            closeCheckoutModal();
            updateBookingStatus(id, 'checked-out');
            showToast('Check-out successful!');
            setTimeout(()=>window.location.reload(), 1000);
        } else {
            showToast('Check-out failed', true);
        }
    });
};
function updateBookingStatus(id, status) {
    const badge = document.getElementById('badge-status-'+id);
    if (!badge) return;
    badge.innerText = status.replace('-', ' ').replace(/\b\w/g, l => l.toUpperCase());
    badge.className = 'px-2 py-1 rounded text-xs font-semibold ' +
        (status=='pending' ? 'bg-gray-100 text-gray-700' :
        status=='confirmed' ? 'bg-blue-100 text-blue-700' :
        status=='checked-in' ? 'bg-green-100 text-green-700' :
        status=='checked-out' ? 'bg-amber-100 text-amber-700' :
        status=='cancelled' ? 'bg-red-100 text-red-700' : '');
}
function showToast(msg, error=false) {
    const toast = document.getElementById('toast');
    toast.innerText = msg;
    toast.className = `fixed top-5 right-5 px-4 py-2 rounded shadow-lg z-50 ${error ? 'bg-red-600' : 'bg-green-600'} text-white`;
    toast.classList.remove('hidden');
    setTimeout(()=>toast.classList.add('hidden'), 2000);
}
function printInvoice() {
    window.print();
}
</script>
@endsection

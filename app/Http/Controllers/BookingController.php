<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    public function calendar()
    {
        $bookings = Booking::with(['kamar','guest'])->get();
        $events = [];
        foreach($bookings as $b) {
            $events[] = [
                'id' => $b->id,
                'title' => 'Check-in: '.$b->guest->nama.' ('.$b->kamar->no_kamar.')',
                'start' => $b->check_in,
                'end' => $b->check_in,
                'type' => 'checkin',
            ];
            $events[] = [
                'id' => $b->id.'-out',
                'title' => 'Check-out: '.$b->guest->nama.' ('.$b->kamar->no_kamar.')',
                'start' => $b->check_out,
                'end' => $b->check_out,
                'type' => 'checkout',
            ];
            $events[] = [
                'id' => $b->id.'-occ',
                'title' => 'Occupied: '.$b->kamar->no_kamar,
                'start' => $b->check_in,
                'end' => $b->check_out,
                'type' => 'occupied',
                'display' => 'background',
            ];
        }
        return view('bookings.calendar', compact('events'));
    }

    public function index(Request $request)
    {
        $query = Booking::with(['guest','kamar']);
        if ($request->search) {
            $query->where('id', $request->search)
                ->orWhereHas('guest', function($q) use ($request) {
                    $q->where('nama', 'like', '%'.$request->search.'%');
                })
                ->orWhereHas('kamar', function($q) use ($request) {
                    $q->where('no_kamar', 'like', '%'.$request->search.'%');
                });
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->date_start) {
            $query->whereDate('check_in', '>=', $request->date_start);
        }
        if ($request->date_end) {
            $query->whereDate('check_out', '<=', $request->date_end);
        }
        $bookings = $query->orderByDesc('id')->paginate(10);
        return view('bookings.index', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'kamar_id' => 'required|exists:kamars,id',
            'payment_method' => 'required',
        ]);
        // Guest selection or creation
        if ($request->guest_id) {
            $guest = Guest::findOrFail($request->guest_id);
        } else {
            $guest = Guest::create([
                'nama' => $request->guest_nama,
                'email' => $request->guest_email,
                'phone' => $request->guest_phone,
                'identity_number' => $request->guest_identity_number,
            ]);
        }
        // Room availability check
        $overlap = Booking::where('kamar_id', $request->kamar_id)
            ->where(function($q) use ($request) {
                $q->whereBetween('check_in', [$request->check_in, $request->check_out])
                  ->orWhereBetween('check_out', [$request->check_in, $request->check_out]);
            })->exists();
        if ($overlap) {
            return response()->json(['success'=>false, 'message'=>'Room not available for selected dates.']);
        }
        $kamar = Kamar::findOrFail($request->kamar_id);
        $days = ceil((strtotime($request->check_out)-strtotime($request->check_in))/86400);
        $total_price = $kamar->harga * $days;
        $booking = Booking::create([
            'guest_id' => $guest->id,
            'kamar_id' => $kamar->id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'status' => 'pending',
            'total_price' => $total_price,
            'special_requests' => $request->special_requests,
            'payment_method' => $request->payment_method,
        ]);
        return response()->json(['success'=>true, 'booking'=>$booking]);
    }

    public function availableRooms(Request $request)
    {
        $check_in = $request->check_in;
        $check_out = $request->check_out;
        $booked = \App\Models\Booking::where(function($q) use ($check_in, $check_out) {
            $q->whereBetween('check_in', [$check_in, $check_out])
              ->orWhereBetween('check_out', [$check_in, $check_out]);
        })->pluck('kamar_id');
        $rooms = \App\Models\Kamar::whereNotIn('id', $booked)->get(['id','no_kamar','tipe_kamar_id','harga']);
        $rooms = $rooms->map(function($r){
            return [
                'id' => $r->id,
                'no_kamar' => $r->no_kamar,
                'harga' => $r->harga,
                'tipe' => $r->tipeKamar->nama_tipe ?? '-',
            ];
        });
        return response()->json($rooms);
    }

    public function checkIn(Request $request, $id)
    {
        $booking = \App\Models\Booking::with('kamar')->findOrFail($id);
        $request->validate([
            'ktp' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'payment_confirmed' => 'required|boolean',
        ]);
        if ($request->hasFile('ktp')) {
            $ktpPath = $request->file('ktp')->store('ktp_uploads', 'public');
            $booking->ktp_path = $ktpPath;
        }
        $booking->status = 'checked-in';
        $booking->checkin_at = now();
        $booking->save();
        // Update room status
        $booking->kamar->status = 'terisi';
        $booking->kamar->save();
        // TODO: generate room key/access, send notification, payment receipt
        return response()->json(['success'=>true, 'booking'=>$booking]);
    }

    public function checkOut(Request $request, $id)
    {
        $booking = \App\Models\Booking::with('kamar')->findOrFail($id);
        $request->validate([
            'additional_charges' => 'nullable|numeric|min:0',
            'final_payment_confirmed' => 'required|boolean',
        ]);
        $booking->status = 'checked-out';
        $booking->checkout_at = now();
        $booking->additional_charges = $request->additional_charges ?? 0;
        $booking->total_price += $booking->additional_charges;
        $booking->save();
        // Update room status
        $booking->kamar->status = 'cleaning';
        $booking->kamar->save();
        // TODO: generate invoice, send notification to housekeeping, revenue reporting
        return response()->json(['success'=>true, 'booking'=>$booking]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReceptionistService;
use Illuminate\Http\Request;

class ReceptionistController extends Controller
{
    public function __construct(private ReceptionistService $service) {}

    // GET /api/receptionist/dashboard
    public function dashboard()
    {
        return response()->json($this->service->getDashboardSummary());
    }

    // POST /api/receptionist/check-in
    public function checkIn(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'guest_id_card' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $reservation = $this->service->checkInGuest($validated['reservation_id'], $validated);
        return response()->json(['message' => 'Check-in berhasil', 'data' => $reservation]);
    }

    // POST /api/receptionist/check-out
    public function checkOut(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'payment_amount' => 'nullable|numeric',
            'payment_method' => 'nullable|in:cash,credit_card,debit_card,transfer,e_wallet',
        ]);

        $paymentData = [];
        if (isset($validated['payment_amount'])) {
            $paymentData = [
                'amount' => $validated['payment_amount'],
                'payment_method' => $validated['payment_method'],
            ];
        }

        $reservation = $this->service->checkOutGuest($validated['reservation_id'], $paymentData);
        return response()->json(['message' => 'Check-out berhasil', 'data' => $reservation]);
    }

    // POST /api/receptionist/reservations
    public function createReservation(Request $request)
    {
        $validated = $request->validate([
            'guest_name' => 'required|string',
            'guest_email' => 'required|email',
            'guest_phone' => 'required|string',
            'guest_id_card' => 'nullable|string',
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'number_of_guests' => 'required|integer|min:1',
            'special_requests' => 'nullable|string',
        ]);

        $reservation = $this->service->createReservation($validated);
        return response()->json(['message' => 'Reservasi berhasil dibuat', 'data' => $reservation], 201);
    }

    // GET /api/receptionist/today-check-ins
    public function todayCheckIns()
    {
        return response()->json($this->service->getTodayCheckIns());
    }

    // GET /api/receptionist/today-check-outs
    public function todayCheckOuts()
    {
        return response()->json($this->service->getTodayCheckOuts());
    }

    // GET /api/receptionist/rooms
    public function rooms()
    {
        return response()->json($this->service->getRoomsData());
    }
}

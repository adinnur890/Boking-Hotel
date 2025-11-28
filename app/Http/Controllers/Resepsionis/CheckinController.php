<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ReceptionistService;
use App\Models\Reservasi;
use App\Models\Kamar;
use Illuminate\Support\Facades\Validator;

class CheckinController extends Controller
{
    protected $receptionistService;

    public function __construct(ReceptionistService $receptionistService)
    {
        $this->receptionistService = $receptionistService;
    }

    // 1. Check-in Manual
    public function manualCheckin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reservasi_id' => 'required|exists:reservasis,id',
            'catatan' => 'nullable|string|max:500',
            'guest_documents' => 'nullable|array',
            'additional_charges' => 'nullable|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $reservasi = $this->receptionistService->checkInGuest(
                $request->reservasi_id, 
                $request->only(['catatan', 'guest_documents', 'additional_charges'])
            );

            return response()->json([
                'success' => true,
                'message' => 'Check-in berhasil',
                'data' => $reservasi
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    // 2. Buat Reservasi Walk-in
    public function createWalkIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_pemesan' => 'required|string|max:100',
            'email_pemesan' => 'required|email',
            'no_telepon_pemesan' => 'required|string|max:20',
            'no_ktp' => 'nullable|string|max:20',
            'id_kamar' => 'required|exists:kamars,id',
            'tgl_checkin' => 'required|date|after_or_equal:today',
            'tgl_checkout' => 'required|date|after:tgl_checkin',
            'jumlah_tamu' => 'required|integer|min:1|max:10',
            'langsung_checkin' => 'boolean',
            'metode_pembayaran' => 'required|in:cash,debit,credit,transfer'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $reservasi = $this->receptionistService->createWalkInReservation($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Reservasi walk-in berhasil dibuat',
                'data' => $reservasi
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    // 3. Lihat Check-in Hari Ini
    public function todayCheckins()
    {
        $checkins = $this->receptionistService->getTodayCheckIns();
        return response()->json(['data' => $checkins]);
    }

    // 4. Lihat Check-out Hari Ini
    public function todayCheckouts()
    {
        $checkouts = $this->receptionistService->getTodayCheckOuts();
        return response()->json(['data' => $checkouts]);
    }

    // 5. Data Kamar Real-time
    public function roomsData()
    {
        $rooms = $this->receptionistService->getRoomsData();
        return response()->json(['data' => $rooms]);
    }

    // Check-out Guest
    public function checkout(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reservasi_id' => 'required|exists:reservasis,id',
            'additional_charges' => 'nullable|numeric|min:0',
            'damage_notes' => 'nullable|string|max:500',
            'metode_pembayaran' => 'nullable|in:cash,debit,credit,transfer'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $reservasi = $this->receptionistService->checkOutGuest(
                $request->reservasi_id,
                $request->only(['additional_charges', 'damage_notes', 'metode_pembayaran'])
            );

            return response()->json([
                'success' => true,
                'message' => 'Check-out berhasil',
                'data' => $reservasi
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}

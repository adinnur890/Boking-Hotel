<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ReceptionistService;
use App\Models\GuestCommunication;
use Illuminate\Support\Facades\Validator;

class CommunicationController extends Controller
{
    protected $receptionistService;

    public function __construct(ReceptionistService $receptionistService)
    {
        $this->receptionistService = $receptionistService;
    }

    public function pending()
    {
        $communications = $this->receptionistService->getPendingCommunications();
        return response()->json(['data' => $communications]);
    }

    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_reservasi' => 'required|exists:reservasis,id',
            'type' => 'required|in:phone,fax,email,whatsapp,internal',
            'direction' => 'required|in:incoming,outgoing',
            'message' => 'required|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $communication = $this->receptionistService->createCommunication($request->all());
            return response()->json([
                'success' => true,
                'message' => 'Komunikasi berhasil dicatat',
                'data' => $communication
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function respond(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'response' => 'required|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $response = $this->receptionistService->respondToCommunication($id, $request->response);
            return response()->json([
                'success' => true,
                'message' => 'Respon berhasil dikirim',
                'data' => $response
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,responded,resolved'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $communication = GuestCommunication::findOrFail($id);
            $communication->update([
                'status' => $request->status,
                'handled_by' => auth()->id(),
                'handled_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status komunikasi berhasil diupdate',
                'data' => $communication
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}

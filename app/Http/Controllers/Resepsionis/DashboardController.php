<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ReceptionistService;
use App\Models\Reservasi;
use App\Models\Kamar;
use App\Models\GuestCommunication;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected $receptionistService;

    public function __construct(ReceptionistService $receptionistService)
    {
        $this->receptionistService = $receptionistService;
    }

    public function index()
    {
        $summary = $this->receptionistService->getDashboardSummary();
        $todayCheckins = $this->receptionistService->getTodayCheckIns();
        $todayCheckouts = $this->receptionistService->getTodayCheckOuts();
        $roomsData = $this->receptionistService->getRoomsData();
        $pendingComms = $this->receptionistService->getPendingCommunications();
        
        return view('resepsionis.dashboard', compact(
            'summary', 'todayCheckins', 'todayCheckouts', 'roomsData', 'pendingComms'
        ));
    }

    public function getRealTimeData()
    {
        return response()->json([
            'summary' => $this->receptionistService->getDashboardSummary(),
            'rooms' => $this->receptionistService->getRoomsData(),
            'communications' => $this->receptionistService->getPendingCommunications()
        ]);
    }
}

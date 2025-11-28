<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Resepsionis\DashboardController;
use App\Http\Controllers\Resepsionis\CheckinController;
use App\Http\Controllers\Api\CommunicationController;

/*
|--------------------------------------------------------------------------
| Receptionist API Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('receptionist')->group(function () {
    
    // Dashboard Real-time Data
    Route::get('/dashboard/realtime', [DashboardController::class, 'getRealTimeData']);
    
    // Check-in Operations
    Route::prefix('checkin')->group(function () {
        Route::post('/manual', [CheckinController::class, 'manualCheckin']);
        Route::post('/walk-in', [CheckinController::class, 'createWalkIn']);
        Route::get('/today', [CheckinController::class, 'todayCheckins']);
        Route::post('/checkout', [CheckinController::class, 'checkout']);
    });
    
    // Check-out Operations
    Route::get('/checkout/today', [CheckinController::class, 'todayCheckouts']);
    
    // Room Management
    Route::get('/rooms/data', [CheckinController::class, 'roomsData']);
    
    // Communication Panel
    Route::prefix('communications')->group(function () {
        Route::get('/pending', [CommunicationController::class, 'pending']);
        Route::post('/create', [CommunicationController::class, 'create']);
        Route::post('/{id}/respond', [CommunicationController::class, 'respond']);
        Route::patch('/{id}/status', [CommunicationController::class, 'updateStatus']);
    });
    
    // Quick Actions
    Route::prefix('quick')->group(function () {
        Route::get('/available-rooms', function() {
            return response()->json([
                'data' => \App\Models\Kamar::where('status', 'tersedia')
                    ->with('tipeKamar')
                    ->get()
                    ->map(fn($k) => [
                        'id' => $k->id,
                        'no_kamar' => $k->no_kamar,
                        'tipe' => $k->tipeKamar?->nama ?? 'Standard',
                        'harga' => $k->harga_formatted,
                        'kapasitas' => $k->kapasitas
                    ])
            ]);
        });
        
        Route::get('/pending-reservations', function() {
            return response()->json([
                'data' => \App\Models\Reservasi::with(['kamar', 'user'])
                    ->whereIn('status', ['confirmed', 'paid'])
                    ->whereDate('tgl_checkin', '<=', today())
                    ->latest()
                    ->take(10)
                    ->get()
            ]);
        });
    });
});
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ReceptionistController;
use App\Http\Controllers\Api\CommunicationController;

Route::middleware('auth:sanctum')->group(function () {
    
    // Dashboard Summary
    Route::get('/receptionist/dashboard', [ReceptionistController::class, 'dashboard']);
    
    // Check-in & Check-out
    Route::post('/receptionist/check-in', [ReceptionistController::class, 'checkIn']);
    Route::post('/receptionist/check-out', [ReceptionistController::class, 'checkOut']);
    
    // Reservasi
    Route::post('/receptionist/reservations', [ReceptionistController::class, 'createReservation']);
    
    // Data Check-in/Check-out Hari Ini
    Route::get('/receptionist/today-check-ins', [ReceptionistController::class, 'todayCheckIns']);
    Route::get('/receptionist/today-check-outs', [ReceptionistController::class, 'todayCheckOuts']);
    
    // Data Kamar
    Route::get('/receptionist/rooms', [ReceptionistController::class, 'rooms']);
    
    // Komunikasi/Chat
    Route::get('/communications', [CommunicationController::class, 'index']);
    Route::post('/communications', [CommunicationController::class, 'store']);
    Route::patch('/communications/{id}/respond', [CommunicationController::class, 'respond']);
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\ParkingSessionController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\ValetController;
use App\Http\Controllers\ReportController;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::get('/branches', [BranchController::class, 'index']);
    Route::post('/branches', [BranchController::class, 'store']);

    Route::get('/parking-sessions', [ParkingSessionController::class, 'index']);
    Route::post('/parking-sessions', [ParkingSessionController::class, 'store']);
    Route::post('/parking-sessions/{id}/close', [ParkingSessionController::class, 'close']);

    Route::get('/incidents', [IncidentController::class, 'index']);
    Route::post('/incidents', [IncidentController::class, 'store']);
    Route::post('/incidents/{id}/resolve', [IncidentController::class, 'resolve']);

    Route::get('/valet', [ValetController::class, 'index']);
    Route::post('/valet', [ValetController::class, 'createTicket']);
    Route::post('/valet/{id}/deliver', [ValetController::class, 'deliver']);

    Route::post('/reports/daily', [ReportController::class, 'daily']);
});

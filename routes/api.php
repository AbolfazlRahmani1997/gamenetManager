<?php

use App\Http\Controllers\Publics\FreeSliceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// کنترلرهای احراز هویت
use App\Http\Controllers\AuthController;

// کنترلرهای Owner
use App\Http\Controllers\Owner\{
    VenueController,
    DeviceController,
    GameController,
    GameDeviceController,
    TimingController,
    ReservationController
};

use App\Http\Controllers\User\{
    SearchController,
    BookingController
};

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| این فایل مسیرهای تمام API رو نگه می‌داره.
| برای owner از prefix /owner استفاده می‌کنیم.
| برای user از مسیر مستقیم /api شروع می‌کنیم.
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->get('/me', [AuthController::class, 'me']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);


// ✅ Route تست اتصال
Route::get('/ping', fn() => response()->json(['message' => 'API online ✅']));


// ============================================================
// 👑 OWNER ROUTES
// ============================================================
Route::prefix('owner')->middleware('auth:sanctum')->group(function () {


    Route::get('/venues', [VenueController::class, 'index']);
    Route::post('/venues', [VenueController::class, 'store']);
    Route::put('/venues/{venue}', [VenueController::class, 'update']);
    Route::delete('/venues/{venue}', [VenueController::class, 'destroy']);

    // Devices
    Route::get('/venues/{venue}/devices', [DeviceController::class, 'index']);
    Route::post('/venues/{venue}/devices', [DeviceController::class, 'store']);
    Route::put('/devices/{device}', [DeviceController::class, 'update']);
    Route::delete('/devices/{device}', [DeviceController::class, 'destroy']);
    Route::get('/games', [GameController::class, 'index']);
    Route::post('/games', [GameController::class, 'store']);
    Route::get('/devices/{device}/games', [GameDeviceController::class, 'index']);
    Route::post('/device-games', [GameDeviceController::class, 'store']);
    Route::put('/device-games/{gameDevice}', [GameDeviceController::class, 'update']);
    Route::delete('/device-games/{gameDevice}', [GameDeviceController::class, 'destroy']);

    // Timing & Slices
    Route::post('/devices/{device}/schedule', [TimingController::class, 'setSchedule']);
    Route::post('/devices/{device}/timeslots/generate', [TimingController::class, 'generate']);
    Route::post('/devices/{device}/closures', [TimingController::class, 'addClosure']);
    Route::delete('/devices/{device}/closures', [TimingController::class, 'removeClosure']);

    // Reservations overview
    Route::get('/venues/{venue}/reservations', [ReservationController::class, 'index']);
});


Route::get('/public/free-slices/{device_id}', [FreeSliceController::class, 'index']);

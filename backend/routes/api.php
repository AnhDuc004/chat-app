<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Client\ProfileController;
use App\Http\Controllers\Api\FileUploadController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\PresenceController;
use App\Http\Controllers\Api\RoomController;
use Illuminate\Support\Facades\Broadcast;


// Authenticated user info
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/broadcasting/auth', function (Request $request) {
    return Broadcast::auth($request);
})->middleware('auth:api');

// ======================= AUTH ROUTES =======================
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'loginUser']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/refresh', [AuthController::class, 'refreshToken']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');
    Route::post('/login-authorized', [AuthController::class, 'loginAuthorizedUser']);
});

// ======================= CLIENT ROUTES =======================
Route::middleware(['auth:api'])
    ->prefix('user')
    ->group(function () {
        Route::put('/profile', [ProfileController::class, 'updateProfile']);
        Route::get('/profile', [ProfileController::class, 'showProfile']);
        // 
        Route::get('/search', [ProfileController::class, 'searchByEmail']);

        Route::patch('/change-password', [AuthController::class, 'changePassword']);
        Route::patch('/update-language', [AuthController::class, 'updateLanguage']);
        Route::post('/rooms', [RoomController::class, 'createRoom']);
        Route::post('/rooms/{room}/members', [RoomController::class, 'addMembers']);
        Route::delete('/rooms/{room}/members', [RoomController::class, 'removeMembers']);

        Route::get('/rooms', [RoomController::class, 'listRooms']);
        Route::get('/rooms/{id}/members', [RoomController::class, 'listMembers']);
        Route::get('/rooms/{id}', [RoomController::class, 'showRoom']);
        //
        Route::get('/rooms/{id}/messages', [MessageController::class, 'listMess']);
        Route::post('/messages', [RoomController::class, 'send']);
        Route::delete('/messages/{id}', [MessageController::class, 'destroy']);
        Route::patch('/messages/{id}', [MessageController::class, 'update']);
        Route::post('/uploads', [FileUploadController::class, 'upload']);
        Route::post('/messages/{id}/read', [MessageController::class, 'read']);
        Route::get('/messages/{id}/readers', [MessageController::class, 'readers']);


        // Presence
        Route::post('/presence', [PresenceController::class, 'update']);
        Route::get('/presence', [PresenceController::class, 'show']);
        Route::get('/presence/users', [PresenceController::class, 'index']);
    });

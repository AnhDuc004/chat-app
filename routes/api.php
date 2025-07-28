<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Client\ProfileController;
use App\Http\Controllers\Api\Admin\UserManageController;
use App\Http\Controllers\Api\Admin\RolePermissionController;
use App\Http\Controllers\Api\SystemMessageController;

// Authenticated user info
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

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
        Route::patch('/change-password', [AuthController::class, 'changePassword']);
        Route::patch('/update-language', [AuthController::class, 'updateLanguage']);
    });

// ======================= SYSTEM MESSAGE ROUTES =======================
Route::middleware(['auth:api'])
    ->prefix('conversation')
    ->group(function () {
        Route::post('/', [SystemMessageController::class, 'createConversation']);
        Route::get('/', [SystemMessageController::class, 'getConversations']);
        Route::get('/{conversationId}', [SystemMessageController::class, 'getConversationById']);
        Route::get('/{conversationId}/messages', [SystemMessageController::class, 'getMessages']);
        Route::post('/messages/update-status', [SystemMessageController::class, 'updateMessageStatus']);
        Route::get('/{conversationId}/messages/older', [SystemMessageController::class, 'loadOlder']);
        Route::post('/message/send', [SystemMessageController::class, 'sendMessage']);
    });

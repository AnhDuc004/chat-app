<?php

use App\Http\Controllers\Api\Admin\InvoiceController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\Admin\ServiceController;
use App\Http\Controllers\Api\Client\ReviewController;
use App\Http\Controllers\Api\SystemRevenueController;
use App\Http\Controllers\Api\Admin\CategoryController;
use App\Http\Controllers\Api\Admin\DashBoardController;
use App\Http\Controllers\Api\Client\ProfileController;
use App\Http\Controllers\Api\Admin\UserManageController;
use App\Http\Controllers\Api\Provider\PromotionController;
use App\Http\Controllers\Api\Admin\StripeWebhookController;
use App\Http\Controllers\Api\Admin\ProviderManageController;
use App\Http\Controllers\Api\Admin\ProviderInvoiceController;
use App\Http\Controllers\Api\Client\FavoriteServiceController;
use App\Http\Controllers\Api\Client\ProviderProfileController;
use App\Http\Controllers\Api\Provider\AvailableSlotController;
use App\Http\Controllers\Api\Provider\ProviderController;
use App\Http\Controllers\Api\Provider\ProviderScheduleController;

use App\Http\Controllers\Api\Provider\ServiceManageController;
use App\Http\Controllers\Api\Admin\MonthlyRevenueReportController;
use App\Http\Controllers\Api\Admin\RolePermissionController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\SystemMessageController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| These routes are loaded by the RouteServiceProvider and assigned to
| the "api" middleware group. Build something great!
*/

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


// ======================= ADMIN ROUTES =======================
Route::middleware(['auth:api', 'role:Admin'])
    ->prefix('admin')
    ->group(function () {
        // Admin profile - đặt lên đầu để không bị nhầm với route động
        Route::get('/profile', [ProfileController::class, 'showProfile']);
        Route::put('/profile', [ProfileController::class, 'updateProfile']);
        Route::post('/profile', [ProfileController::class, 'updateProfile']);

        // User Management
        Route::get('/users', [UserManageController::class, 'listUsers']);
        Route::get('/users/{id}', [UserManageController::class, 'getUserById']);
        Route::post('/users', [UserManageController::class, 'createUser']);
        Route::put('/users/{id}', [UserManageController::class, 'updateUser']);
        Route::get('/users-paginate', [UserManageController::class, 'listUsersPaginate']);

        // Role Permission Management
        Route::post('/users/{id}/assign-role-permissions', [UserManageController::class, 'assignRoleAndPermissions']);
        Route::get('/role-permission-data', [RolePermissionController::class, 'getRolePermissionData']);


        // Provider Management
        Route::get('/providers/approved', [ProviderManageController::class, 'getApprovedProviders']);
        Route::get('/providers/pending', [ProviderManageController::class, 'getPendingProviders']);
        Route::get('/providers/rejected', [ProviderManageController::class, 'getRejectedProviders']);
        Route::post('/providers/{id}/approve', [ProviderManageController::class, 'approveProvider']);
        Route::post('/providers/{id}/reject', [ProviderManageController::class, 'rejectProvider']);

        // Service Management
        Route::post('/services', [ServiceController::class, 'store']);
        Route::post('/services/{id}', [ServiceController::class, 'update']);

        // Category Management
        Route::post('/', [CategoryController::class, 'store']);
        Route::put('/{id}', [CategoryController::class, 'update']);
        Route::delete('/{id}', [CategoryController::class, 'destroy']);

        // Invoice Management
        Route::get('invoices', [InvoiceController::class, 'index']);
        Route::get('/invoices/export-pdf', [InvoiceController::class, 'exportPDF']);



        // Category Management
        Route::prefix('categories')->group(function () {
            Route::get('/', [CategoryController::class, 'index']);
            Route::post('/', [CategoryController::class, 'store']);
            Route::post('/{id}', [CategoryController::class, 'update']);
            Route::delete('/{id}', [CategoryController::class, 'destroy']);
        });

        // System Revenue Management
        Route::get('/system-revenue', [SystemRevenueController::class, 'index']);
        Route::get('/system-revenue/total', [SystemRevenueController::class, 'total']);
        Route::get('/stats', [DashBoardController::class, 'getStats']);
        Route::get('/top-providers', [DashBoardController::class, 'getTopProvidersByRating']);
        Route::get('/popular-services', [DashBoardController::class, 'getPopularServices']);
        Route::get('/recent-appointments', [DashBoardController::class, 'getRecentAppointments']);

        // Monthly Revenue Report
        Route::post('/monthly-revenue-report/send', [MonthlyRevenueReportController::class, 'sendMonthlyReport']);
        Route::get('/monthly-revenue-report/test', [MonthlyRevenueReportController::class, 'testReport']);

        // Revenue Provider invoice manager
        Route::get('provider-invoices', [ProviderInvoiceController::class, 'index']);

        // Admin Appointments
        Route::get('/appointments', [AppointmentController::class, 'adminIndex']);

        // Admin profile
        // Route::get('/profile', [ProfileController::class, 'showProfile']);
        // Route::put('/profile', [ProfileController::class, 'updateProfile']);
    });


// ======================= CLIENT ROUTES =======================
Route::middleware(['auth:api'])
    ->prefix('user')
    ->group(function () {
        // Profile
        Route::put('/profile', [ProfileController::class, 'updateProfile']);
        Route::get('/profile', [ProfileController::class, 'showProfile']);

        //Settings
        Route::patch('/change-password', [AuthController::class, 'changePassword']);
        Route::patch('/update-language', action: [AuthController::class, 'updateLanguage']);

        // Favorite Services
        Route::get('/favorite-services', [FavoriteServiceController::class, 'list']);
        Route::post('/favorite-services', [FavoriteServiceController::class, 'add']);
        Route::delete('/favorite-services/{serviceId}', [FavoriteServiceController::class, 'remove']);

        // Reviews
        Route::post('/reviews', [ReviewController::class, 'create']);
        Route::put('/reviews/{id}', [ReviewController::class, 'update']);
        Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);

        // Notis
        Route::get('/notis', [NotificationController::class, 'getNotis']);

        // Appointment
        Route::get('/appointments', [AppointmentController::class, 'getUserAppointments']);
        Route::put('/appointments/{id}', [AppointmentController::class, 'update']);
        Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy']);
        Route::patch('/appointments/{id}/cancel', [AppointmentController::class, 'cancel']);
        Route::get('/appointments/{id}', [AppointmentController::class, 'showAppointmentForUser']);
        Route::post('/appointments/{id}/rebook', [AppointmentController::class, 'rebook']);

        // Provider register
        Route::get('/provider-info', [ProviderProfileController::class, 'getProviderInfo']);
        Route::post('/register-provider', [ProviderProfileController::class, 'registerAsProvider']);

        // Available Slots
        Route::get('/{id}/available-time-slots', [AvailableSlotController::class, 'get']);

        // Get service for booking
        Route::get('/services/booking/{serviceId}', [AppointmentController::class, 'getServiceForBooking']);


        // Payment
        Route::post('/appointments/with-payment', [AppointmentController::class, 'storeWithPayment']);
        Route::post('/appointments/without-payment', [AppointmentController::class, 'storeWithoutPayment']);
        Route::post('/payments/create-intent', [StripeWebhookController::class, 'createPaymentIntent']);
    });


// ======================= POVIDERS ROUTES =======================
Route::middleware(['auth:api', 'role:Provider'])
    ->prefix('provider')
    ->group(function () {
        // Reviews
        Route::get('/reviews/{id}', [ReviewController::class, 'getById']);
        Route::get('/reviews', [ReviewController::class, 'myReviews']);


        // Appointments
        Route::get('/appointments', [AppointmentController::class, 'index']);
        Route::get('/appointments/table', [AppointmentController::class, 'providerIndex']);
        Route::put('/appointments/{id}', [AppointmentController::class, 'update']);
        Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy']);

        // Available Slots
        Route::get('/{id}/available-time-slots', [AvailableSlotController::class, 'get']);

        // Provider Schedules
        Route::prefix('schedules')->group(function () {
            Route::get('/', [ProviderScheduleController::class, 'getAll']);
            Route::get('/{id}', [ProviderScheduleController::class, 'getById']);
            Route::post('/', [ProviderScheduleController::class, 'add']);
            Route::put('/{id}', [ProviderScheduleController::class, 'update']);
            Route::delete('/{id}', [ProviderScheduleController::class, 'delete']);
        });

        // Invoice Management
        Route::get('/invoices', [ProviderController::class, 'getAllInvoices']);
        Route::get('/invoices/{providerInvoiceId}', [ProviderController::class, 'getInvoicesByProviderInvoice']);

        // Available Slots
        Route::get('/{id}/available-time-slots', [AvailableSlotController::class, 'get']);

        // Promotion
        Route::prefix('promotions')->group(function () {
            Route::get('/', [PromotionController::class, 'index']);
            Route::get('/get-all-by-provider', [PromotionController::class, 'getAllByProvider']);
            Route::post('/', [PromotionController::class, 'store']);
            Route::get('/{id}', [PromotionController::class, 'show']);
            Route::put('/{id}', [PromotionController::class, 'update']);
            Route::patch('/{id}/toggle-active', [PromotionController::class, 'toggleActive']);
            Route::post('/validate', [PromotionController::class, 'validatePromotion']);
            Route::patch('/{id}/increment-usage', [PromotionController::class, 'incrementUsage']);
        });

        // Service Manage
        Route::get('/services', [ServiceManageController::class, 'getAllService']);
        Route::post('/services', [ServiceManageController::class, 'createService']);
        Route::post('/services/{id}', [ServiceManageController::class, 'editService']);
        Route::get('/appointments/list-client-use-service', [AppointmentController::class, 'getClientUseService']);

        // Provider profile
        Route::get('/profile', [ProfileController::class, 'showProfile']);
        Route::put('/profile', [ProfileController::class, 'updateProfile']);

        // Provider Dashboard
        Route::get('/stats', [DashboardController::class, 'getProviderDashboardStats']);
        Route::get('/revenue-chart', [DashboardController::class, 'getRevenueByWeek']);
        Route::get('/appointment-status-chart', [DashboardController::class, 'getAppointmentStatusChart']);
        Route::get('/upcoming-appointments', [DashboardController::class, 'getUpcomingAppointmentsForProvider']);
        Route::get('/recent-reviews', [DashboardController::class, 'getRecentReviewsForProvider']);

        // Refund Appointment
        Route::post('/appointments/{id}/refund', [AppointmentController::class, 'refund']);
    });


// ======================= PUBLIC ROUTES =======================
Route::prefix('categories')->group(function () {
    Route::get('/active-status', [CategoryController::class, 'indexActiveStatus']);
    Route::get('/{id}', [CategoryController::class, 'show']);
});
Route::prefix('services')->group(function () {
    Route::get('/', [ServiceController::class, 'index']);
    Route::get('/top-used', [ServiceController::class, 'getTopUsedServices']);
    Route::get('/{id}', [ServiceController::class, 'show']);
});

// Review Management
Route::get('/reviews', [ReviewController::class, 'getAll']);

// Payment
Route::post('/appointments/with-payment', [AppointmentController::class, 'storeWithPayment']);
Route::post('/appointments/without-payment', [AppointmentController::class, 'storeWithoutPayment']);

Route::post('/payments/create-intent', [StripeWebhookController::class, 'createPaymentIntent']);
Route::patch('/appointments/{id}/cancel', [AppointmentController::class, 'cancel']);



Route::get('/reviews/{serviceId}', [ReviewController::class, 'getAll']);

// webhook xử lý thanh toán
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle']);
Route::get('invoices', [InvoiceController::class, 'index']);

Route::get('/top-providers', [UserManageController::class, 'topProviders']);

// ======================= SYSTEM MESSAGE ROUTES =======================

Route::middleware(['auth:api'])
    ->prefix('conversation')
    ->group(function () {
        Route::post(('/'), [SystemMessageController::class, 'createConversation']);
        Route::get('/', [SystemMessageController::class, 'getConversations']);
        Route::get('/{conversationId}', [SystemMessageController::class, 'getConversationById']);
        Route::get('/{conversationId}/messages', [SystemMessageController::class, 'getMessages']);
        Route::post('/messages/update-status', [SystemMessageController::class, 'updateMessageStatus']);
        Route::get('/{conversationId}/messages/older', [SystemMessageController::class, 'loadOlder']);
        Route::post('/message/send', [SystemMessageController::class, 'sendMessage']);
    });

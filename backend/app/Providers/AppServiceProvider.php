<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

// Services
use App\Infrastructure\Services\AuthService;
use App\Infrastructure\Services\UserService;
use App\Infrastructure\Services\PromotionService;
use App\Application\Services\AuthServiceInterface;
use App\Application\Services\MessageServiceInterface;
use App\Application\Services\UserServiceInterface;
use App\Infrastructure\Services\UserManageService;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Infrastructure\Services\StripePaymentService;
use App\Application\Services\PromotionServiceInterface;
use App\Domain\Repositories\InvoiceRepositoryInterface;
use App\Domain\Repositories\ServiceRepositoryInterface;
use App\Application\Services\UserManageServiceInterface;
use App\Domain\Repositories\RefTokenRepositoryInterface;
use App\Infrastructure\Services\MailNotificationService;
use App\Application\Services\NotificationServiceInterface;
use App\Application\Services\StorageServiceInterface;
use App\Domain\Repositories\UserManageRepositoryInterface;
use App\Application\Services\StripePaymentServiceInterface;
use App\Domain\Repositories\ChatMessageRepositoryInterface;
use App\Infrastructure\Repositories\EloquentUserRepository;
use App\Infrastructure\Repositories\EloquentRefTokenRepository;
use App\Domain\Repositories\ChatConversationRepositoryInterface;
use App\Domain\Repositories\MessageRepositoryInterface;
use App\Domain\Repositories\MessageStatusRepositoryInterface;
use App\Infrastructure\Repositories\EloquentUserManageRepository;
use App\Domain\Repositories\PasswordResetTokenRepositoryInterface;
use App\Domain\Repositories\PresenceRepositoryInterface;
use App\Domain\Repositories\RolePermissionRepositoryInterface;
use App\Domain\Repositories\RoomRepositoryInterface;
use App\Domain\Repositories\RoomUserRepositoryInterface;
use App\Domain\Repositories\UploadedFileRepositoryInterface;
use App\Infrastructure\Repositories\EloquentPasswordResetTokenRepository;
use App\Infrastructure\Repositories\MessageRepository;
use App\Infrastructure\Repositories\MessageStatusRepository;
use App\Infrastructure\Repositories\PresenceRepository;
use App\Infrastructure\Repositories\RolePermissionRepository;
use App\Infrastructure\Repositories\RoomRepository;
use App\Infrastructure\Repositories\RoomUserRepository;
use App\Infrastructure\Repositories\UploadedFileRepository;
use App\Infrastructure\Services\MessageService;
use App\Infrastructure\Services\StorageService;
use App\Models\RoomUser;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Repositories
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(RefTokenRepositoryInterface::class, EloquentRefTokenRepository::class);
        $this->app->bind(UserManageRepositoryInterface::class, EloquentUserManageRepository::class);
        $this->app->bind(PasswordResetTokenRepositoryInterface::class, EloquentPasswordResetTokenRepository::class);

        // User
        $this->app->bind(UserServiceInterface::class, UserService::class);
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);

        // Role Permission
        $this->app->bind(RolePermissionRepositoryInterface::class, RolePermissionRepository::class);

        // Services
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(UserManageServiceInterface::class, UserManageService::class);
        $this->app->bind(StorageServiceInterface::class, StorageService::class);

        // Repositories
        $this->app->bind(RefTokenRepositoryInterface::class, EloquentRefTokenRepository::class);
        $this->app->bind(UserManageRepositoryInterface::class, EloquentUserManageRepository::class);

        $this->app->bind(PasswordResetTokenRepositoryInterface::class, EloquentPasswordResetTokenRepository::class);

        // Chat
        $this->app->bind(RoomRepositoryInterface::class, RoomRepository::class);
        $this->app->bind(RoomUserRepositoryInterface::class, RoomUserRepository::class);
        $this->app->bind(MessageRepositoryInterface::class, MessageRepository::class);
        $this->app->bind(MessageServiceInterface::class, concrete: MessageService::class);

        //Uploads
        $this->app->bind(UploadedFileRepositoryInterface::class, UploadedFileRepository::class);

        //
        $this->app->bind(PresenceRepositoryInterface::class, PresenceRepository::class);
        $this->app->bind(MessageStatusRepositoryInterface::class, MessageStatusRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(125);
    }
}

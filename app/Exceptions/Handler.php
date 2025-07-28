<?php

namespace App\Exceptions;

use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Spatie\Permission\Exceptions\UnauthorizedException as SpatieUnauthorizedException;
use Throwable;

class Handler extends ExceptionHandler
{
    const AUTH_ERR = "Bạn không có quyền thực hiện hành động này";
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $exception)
    {
        if ($exception instanceof DomainException) {
            return response()->json([
                'status' => $exception->getStatusCode(),
                'message' => $exception->getMessage(),
            ], $exception->getStatusCode());
        }

        if ($exception instanceof SpatieUnauthorizedException || $exception instanceof AuthorizationException) {
            return ApiResponse::permission(self::AUTH_ERR);
        }

        return parent::render($request, $exception);
    }

    public function unauthenticated($request, AuthenticationException $exception)
    {
        $errors = config('constparam.errors');

        if ($request->expectsJson()) {
            return ApiResponse::fail($errors['UNAUTHENTICATED']['message'], $errors['UNAUTHENTICATED']['status']);
        }
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Application\UseCases\Auth\ChangePasswordUseCase;
use App\Application\UseCases\Auth\ForgotPasswordUseCase;
use App\Application\UseCases\Auth\LoginAuthorizedUserUseCase;
use App\Application\UseCases\Auth\LoginUseCase;
use App\Application\UseCases\Auth\LogoutUseCase;
use App\Application\UseCases\Auth\RefreshTokenUseCase;
use App\Application\UseCases\Auth\RegisterUseCase;
use App\Application\UseCases\Auth\ResetPasswordUseCase;
use App\Application\UseCases\Auth\UpdateLanguageUseCase;
use App\Helpers\DomainException;
use App\Helpers\ApiResponse;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RefreshTokenRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\UpdateLanguageRequest;

class AuthController
{

    public function __construct(
        private LoginUseCase $loginUC,
        private LoginAuthorizedUserUseCase $loginAuthorUC,
        private RegisterUseCase $registerUC,
        private RefreshTokenUseCase $refreshTokenUC,
        private ForgotPasswordUseCase $forgotPasswordUC,
        private ResetPasswordUseCase $resetPasswordUC,
        private LogoutUseCase $logoutUC,
        private ChangePasswordUseCase $changePasswordUC,
        private UpdateLanguageUseCase $updateLanguageUC
    ) {}

    public function loginUser(LoginRequest $request)
    {
        try {
            $data = $request->validated();
            $result = $this->loginUC->execute($data);

            return ApiResponse::success($result);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode(), $e->getErrors());
        }
    }

    public function loginAuthorizedUser(LoginRequest $request)
    {
        try {
            $data = $request->validated();
            $result = $this->loginAuthorUC->execute($data);

            return ApiResponse::success($result);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode(), $e->getErrors());
        }
    }

    public function register(RegisterRequest $request)
    {
        try {
            $data = $request->validated();
            $this->registerUC->execute($data);

            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function refreshToken(RefreshTokenRequest $request)
    {
        try {
            $data = $request->validated();
            $result = $this->refreshTokenUC->execute($data['refresh_token']);

            return ApiResponse::success($result);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        try {
            $data = $request->validated();
            $this->forgotPasswordUC->execute($data['email']);

            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
    public function resetPassword(ResetPasswordRequest $request)
    {
        try {
            $data = $request->validated();
            $data['token'] = $request->query('token') ?? '';
            $result = $this->resetPasswordUC->execute($data);

            return ApiResponse::success($result);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        try {
            $this->changePasswordUC->execute($request->validated());
            return ApiResponse::success(message: 'Đổi mật khẩu thành công');
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function updateLanguage(UpdateLanguageRequest $request)
    {
        $this->updateLanguageUC->execute($request->validated());
        return ApiResponse::success(message: 'Cập nhật ngôn ngữ thành công');
    }

    public function logout()
    {
        try {
            $this->logoutUC->execute();

            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
}

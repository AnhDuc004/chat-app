<?php

namespace App\Application\UseCases\Auth;

use App\Application\Services\AuthServiceInterface;
use App\Application\Services\UserServiceInterface;
use App\Helpers\DomainException;

class ForgotPasswordUseCase
{

    public function __construct(
        private UserServiceInterface $userService,
        private AuthServiceInterface $authService
    ) {}

    public function execute(string $email): void
    {

        $errors = config('constparam.errors');

        $user = $this->userService->findByEmail($email);

        if (!$user) {
            throw new DomainException($errors['USER_NOT_FOUND']['message'], $errors['USER_NOT_FOUND']['status']);
        }

        $token = $this->authService->createPasswordResetToken();

        $data = [
            'email' => $email,
            'token' => $token
        ];

        $this->authService->savePasswordResetToken($data);

        // Send email
    }
}

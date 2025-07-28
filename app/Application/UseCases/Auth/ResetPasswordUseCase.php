<?php

namespace App\Application\UseCases\Auth;

use App\Application\Services\AuthServiceInterface;
use App\Application\Services\UserServiceInterface;
use App\Helpers\DomainException;
use App\Models\User;

class ResetPasswordUseCase
{

    public function __construct(
        private AuthServiceInterface $authService,
        private UserServiceInterface $userService
    ) {}

    public function execute(array $data): void
    {
        $errors = config('constparam.errors');

        $tokenEntity = $this->authService->findPasswordRsTokenByToken($data['token']);

        if (!$tokenEntity) {
            throw new DomainException($errors['PASSWORD_RESET_TOKEN_INVALID']['message'], $errors['PASSWORD_RESET_TOKEN_INVALID']['status']);
        }

        $user = $this->userService->findByEmail($tokenEntity->getEmail());

        if (!$user) {
            throw new DomainException($errors['USER_NOT_FOUND']['message'], $errors['USER_NOT_FOUND']['status']);
        }

        $hashedPassword = $this->authService->hashPassword($data['password']);
        $changed = $this->userService->changePassword($user->getId(), $hashedPassword);

        if (!$changed) {
            throw new DomainException($errors['CHANGE_PASSWORD_FAILED']['message'], $errors['CHANGE_PASSWORD_FAILED']['status']);
        }

        $this->authService->deletePasswordResetToken($tokenEntity->getEmail());
    }
}

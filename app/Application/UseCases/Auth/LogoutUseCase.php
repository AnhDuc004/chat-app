<?php

namespace App\Application\UseCases\Auth;

use App\Application\Services\AuthServiceInterface;

class LogoutUseCase
{
    public function __construct(private AuthServiceInterface $authService) {}

    public function execute(): void
    {
        $user = $this->authService->getCurrentUser();

        $this->authService->revokeRefTokenByUserId($user->getId());
        $this->authService->logout();
    }
}

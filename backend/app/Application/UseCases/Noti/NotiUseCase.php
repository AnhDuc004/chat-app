<?php

namespace App\Application\UseCases\Noti;

use App\Application\Services\SystemBroadcastServiceInterface;
use App\Infrastructure\Services\AuthService;

class NotiUseCase
{
    public function __construct(
        private AuthService $authService,
        private SystemBroadcastServiceInterface $systemBroadcastService
    ) {}
    public function getNotis(): array
    {
        $user = $this->authService->getCurrentUser();

        return $this->systemBroadcastService->getNotis($user->getId());
    }
}

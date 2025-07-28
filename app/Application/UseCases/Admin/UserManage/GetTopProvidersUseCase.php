<?php

namespace App\Application\UseCases\Admin\UserManage;

use App\Application\Services\UserServiceInterface;

class GetTopProvidersUseCase
{
    public function __construct(
        protected UserServiceInterface $userService
    ) {}

    public function execute(int $limit = 10): array
    {
        return $this->userService->getTopProvidersByAppointments($limit);
    }
}

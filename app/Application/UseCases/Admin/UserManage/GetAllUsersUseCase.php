<?php 

namespace App\Application\UseCases\Admin\UserManage;

use App\Application\Services\UserManageServiceInterface;

class GetAllUsersUseCase
{
    public function __construct(
        protected UserManageServiceInterface $userManageService
    ) {}

    public function execute(): array
    {
        return $this->userManageService->listUsers();
    }
}
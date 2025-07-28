<?php

namespace App\Application\UseCases\Admin\UserManage;

use App\Application\Services\UserManageServiceInterface;
use App\Helpers\DomainException;

class AssignRoleAndPermissionsUseCase
{
    public function __construct(
        protected UserManageServiceInterface $userService
    ) {}

    public function execute(int $userId, array $roles = [], array $permissions = []): void
    {
        $errors = config('constparam.errors');
        $user = $this->userService->getUserById($userId);

        if (!$user) {
            throw new DomainException($errors['USER_NOT_FOUND']['message'], $errors['USER_NOT_FOUND']['status']);
        }

        $this->userService->assignRoleAndPermissions($userId, $roles, $permissions);
    }
}

<?php

namespace App\Infrastructure\Services;

use App\Application\Services\AuthorizationServiceInterface;
use App\Domain\Repositories\UserManageRepositoryInterface;

class AuthorizationService implements AuthorizationServiceInterface
{

    public function __construct(private UserManageRepositoryInterface $userManageRepo) {}

    public function assignPermissionToUser(int $userId, string $permission): void {}

    public function assignRoleToUser(int $userId, string $role): void
    {
        $this->userManageRepo->assignRole($userId, $role);
    }

    public function revokePermissionFromUser(int $userId, string $permission): void {}

    public function revokeRoleFromUser(int $userId, string $role): void {}

    public function userHasPermission(int $userId, string $permission): bool
    {
        return true;
    }

    public function userHasRole(int $userId, string $role): bool
    {
        return true;
    }
}

<?php

namespace App\Application\UseCases\RolePermission;

use App\Domain\Repositories\RolePermissionRepositoryInterface;

class GetRolePermissionDataUseCase
{
    public function __construct(private RolePermissionRepositoryInterface $repository) {}

    public function execute(?int $userId = null): array
    {
        $roles = $this->repository->getAllRoles();
        $permissions = $this->repository->getAllPermissions();

        $userData = null;

        if ($userId !== null) {
            $userData = $this->repository->getUserRolesAndPermissions($userId);
        }

        return [
            'roles' => $roles,
            'permissions' => $permissions,
            'user' => $userData,
        ];
    }
}

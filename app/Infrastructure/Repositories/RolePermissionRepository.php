<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\RolePermissionRepositoryInterface;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionRepository implements RolePermissionRepositoryInterface
{
    public function getAllRoles(): array
    {
        return Role::select('id', 'name')->get()->toArray();
    }

    public function getAllPermissions(): array
    {
        return Permission::select('id', 'name')->get()->toArray();
    }

    public function getUserRolesAndPermissions(int $userId): array
    {
        $user = User::findOrFail($userId);

        return [
            'roles' => $user->getRoleNames()->toArray(),
            'permissions' => $user->getPermissionNames()->toArray(),
        ];
    }
}

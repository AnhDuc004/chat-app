<?php

namespace App\Domain\Repositories;

interface RolePermissionRepositoryInterface
{
    public function getAllRoles(): array;
    public function getAllPermissions(): array;
    public function getUserRolesAndPermissions(int $userId): array;
}

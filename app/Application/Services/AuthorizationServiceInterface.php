<?php

namespace App\Application\Services;

interface AuthorizationServiceInterface
{

    public function assignPermissionToUser(int $userId, string $permission): void;

    public function revokePermissionFromUser(int $userId, string $permission): void;

    public function userHasPermission(int $userId, string $permission): bool;

    public function assignRoleToUser(int $userId, string $role): void;

    public function revokeRoleFromUser(int $userId, string $role): void;

    public function userHasRole(int $userId, string $role): bool;
}

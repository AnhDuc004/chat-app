<?php

namespace App\Application\Services;

use App\Domain\Entities\UserEntity;

interface UserManageServiceInterface
{
    public function listUsers(): array;

    public function getUserById(int $id): ?UserEntity;

    public function createUser(array $data): UserEntity;

    public function updateUser(int $id, array $data): UserEntity;

    public function assignRoleAndPermissions(int $userId, array $roles = [], array $permissions = []): void;

    public function paginate(int $perPage, int $page, array $filters, ?string $search);
}

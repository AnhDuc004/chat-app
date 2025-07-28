<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\UserEntity;

interface UserManageRepositoryInterface
{
    public function all(): array;
    public function find(int $id): ?UserEntity;
    public function create(array $data): UserEntity;
    public function update(int $id, array $data): UserEntity;
    public function assignRole(int $userId, string $role): void;
    public function paginate(int $perPage = 10, int $page = 1, array $filters = [], ?string $search = null);
}

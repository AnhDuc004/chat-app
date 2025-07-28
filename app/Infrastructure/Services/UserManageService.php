<?php

namespace App\Infrastructure\Services;

use App\Application\Services\UserManageServiceInterface;
use App\Domain\Repositories\UserManageRepositoryInterface;
use App\Domain\Entities\UserEntity;
use App\Infrastructure\Actions\AssignRoleToUser;

class UserManageService implements UserManageServiceInterface
{
    public function __construct(
        private UserManageRepositoryInterface $userRepo,
        private AssignRoleToUser $roleAssigner
    ) {}

    public function listUsers(): array
    {
        return $this->userRepo->all();
    }

    public function getUserById(int $id): ?UserEntity
    {
        return $this->userRepo->find($id);
    }

    public function createUser(array $data): UserEntity
    {
        return $this->userRepo->create($data);
    }

    public function updateUser(int $id, array $data): UserEntity
    {
        return $this->userRepo->update($id, $data);
    }

    public function assignRoleAndPermissions(int $userId, array $roles = [], array $permissions = []): void
    {
        $userEntity = $this->userRepo->find($userId);

        $this->roleAssigner->execute($userEntity->getId(), $roles, $permissions);
    }

    public function paginate(int $perPage, int $page, array $filters, ?string $search)
    {
        return $this->userRepo->paginate($perPage, $page, $filters, $search);
    }
}

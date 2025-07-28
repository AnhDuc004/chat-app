<?php

namespace App\Infrastructure\Services;

use App\Application\Services\AuthServiceInterface;
use App\Application\Services\UserServiceInterface;
use App\Domain\Entities\UserEntity;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Models\User;

class UserService implements UserServiceInterface
{

    public function __construct(private UserRepositoryInterface $userRepo, private AuthServiceInterface $authService) {}


    public function createUser(array $data): void
    {

        $hashPassword = $this->authService->hashPassword($data['password']);

        $data['password_hash'] = $hashPassword;

        $this->userRepo->store($data);
    }

    public function findById(int $id): ?UserEntity
    {
        return $this->userRepo->findById($id);
    }

    public function findByEmail(string $email): ?UserEntity
    {
        return $this->userRepo->findByEmail($email);
    }

    public function changePassword(int $id, string $hashedPassword): bool
    {
        return $this->userRepo->changePassword($id, $hashedPassword);
    }

    public function getProfileClient(): ?UserEntity
    {
        $authUser = auth()->user();
        if (!$authUser) {
            return null;
        }
        return $this->userRepo->getProfileClient();
    }

    public function updateUser(int $id, array $data): bool
    {
        return $this->userRepo->update($id, $data);
    }

    public function getTopProvidersByAppointments(int $limit = 10): array
    {
        return $this->userRepo->getTopProvidersByAppointments($limit);
    }
}

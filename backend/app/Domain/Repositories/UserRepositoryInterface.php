<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\UserEntity;

interface UserRepositoryInterface
{

    public function store(array $data): void;

    public function findById(int $id): ?UserEntity;

    public function findByEmail(string $email): ?UserEntity;

    public function changePassword(int $id, string $hashedPassword): bool;

    public function getProfileClient(): ?UserEntity;

    public function update(int $id, array $data): bool;

    public function updatePassword(int $userId, string $hashedPassword): void;

    public function updateLanguage(int $userId, string $language): void;

    public function getTopProvidersByAppointments(int $limit = 10): array;
}

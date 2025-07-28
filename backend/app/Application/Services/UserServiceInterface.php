<?php

namespace App\Application\Services;

use App\Domain\Entities\UserEntity;
use Illuminate\Http\UploadedFile;

interface UserServiceInterface
{

    public function createUser(array $data): void;

    public function findById(int $id): ?UserEntity;

    public function findByEmail(string $email): ?UserEntity;

    public function changePassword(int $id, string $hashedPassword): bool;

    public function getProfileClient(): ?UserEntity;

    public function updateUser(int $id, array $data): bool;

    public function getTopProvidersByAppointments(int $limit = 10): array;
}

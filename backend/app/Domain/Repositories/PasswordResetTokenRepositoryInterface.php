<?php

namespace App\Domain\Repositories;

use App\Domain\Entities\PasswordResetTokenEntity;

interface PasswordResetTokenRepositoryInterface
{
    public function store(array $data): void;

    public function findByToken(string $token): ?PasswordResetTokenEntity;

    public function delete(string $email): void;
}

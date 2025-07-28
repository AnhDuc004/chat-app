<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\PasswordResetTokenEntity;
use App\Domain\Repositories\PasswordResetTokenRepositoryInterface;
use App\Models\PasswordResetToken;
use Carbon\Carbon;

class EloquentPasswordResetTokenRepository implements PasswordResetTokenRepositoryInterface
{
    public function store(array $data): void
    {
        PasswordResetToken::updateOrInsert(
            ['email' => $data['email']],
            [
                'token' => $data['token'],
                'created_at' => Carbon::now(),
            ]
        );
    }

    public function findByToken(string $token): ?PasswordResetTokenEntity
    {
        $model = PasswordResetToken::where('token', $token)->first();

        if (!$model) return null;


        return new PasswordResetTokenEntity(
            email: $model->email,
            token: $model->token,
            createdAt: $model->created_at ? new \DateTime($model->created_at) : null,
        );
    }

    public function delete(string $email): void
    {
        PasswordResetToken::where('email', $email)->delete();
    }
}

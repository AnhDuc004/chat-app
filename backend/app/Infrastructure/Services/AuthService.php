<?php

namespace App\Infrastructure\Services;

use App\Application\Services\AuthServiceInterface;
use App\Domain\Entities\PasswordResetTokenEntity;
use App\Domain\Entities\RefreshTokenEntity;
use App\Domain\Entities\UserEntity;
use App\Domain\Repositories\PasswordResetTokenRepositoryInterface;
use App\Domain\Repositories\RefTokenRepositoryInterface;
use App\Models\User;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Str;

class AuthService implements AuthServiceInterface
{
    public function __construct(
        private RefTokenRepositoryInterface $refTokenRepo,
        private PasswordResetTokenRepositoryInterface $passwordResetTokenRepo
    ) {}


    public function getCurrentUser(): ?UserEntity
    {
        $model = Auth::user();
        $roles = method_exists($model, 'getRoleNames') ? $model->getRoleNames()->toArray() : [];
        return new UserEntity(
            id: $model->id,
            first_name: $model->first_name,
            last_name: $model->last_name,
            username: $model->username,
            email: $model->email,
            phone: $model->phone,
            email_verified_at: $model->email_verified_at ? new \DateTime($model->email_verified_at) : null,
            password: $model->password,
            status: $model->status,
            bio: $model->bio,
            remember_token: $model->remember_token,
            created_at: $model->created_at ? new \DateTime($model->created_at) : null,
            updated_at: $model->updated_at ? new \DateTime($model->updated_at) : null,
            roles: $roles
        );
    }

    public function checkPassword(string $plain, string $hashed): bool
    {
        return Hash::check($plain, $hashed);
    }

    public function hashPassword(string $value): string
    {
        return Hash::make($value);
    }

    public function revokeRefTokenByUserId(int $userId): void
    {
        $this->refTokenRepo->revokeByUserId($userId);
    }

    public function logout(): void
    {
        JWTAuth::invalidate(JWTAuth::getToken());
    }

    public function createAccessToken(int $id): ?string
    {
        $user = User::find($id);

        return Auth::login($user);
    }

    public function createRefToken(int $id): ?string
    {
        $expiresAt = new DateTime('+' . config('jwt.refresh_ttl') . ' minutes');

        $data = [
            'sub' => $id,
            'random' => rand() . time(),
            'exp' => $expiresAt->getTimestamp(),
        ];

        $refreshToken = JWTAuth::getJWTProvider()->encode($data);

        $this->refTokenRepo->store($id, $refreshToken, $expiresAt);

        return $refreshToken;
    }

    public function findValidRefreshToken(string $refreshToken): ?RefreshTokenEntity
    {
        return $this->refTokenRepo->findValidRefreshToken($refreshToken);
    }

    public function createPasswordResetToken(): string
    {
        $token = Str::random(64);

        return $token;
    }

    public function savePasswordResetToken(array $data): void
    {
        $this->passwordResetTokenRepo->store($data);
    }

    public function deletePasswordResetToken(string $email): void
    {
        $this->passwordResetTokenRepo->delete($email);
    }

    public function findPasswordRsTokenByToken(string $token): ?PasswordResetTokenEntity
    {
        return $this->passwordResetTokenRepo->findByToken($token);
    }

    public function createTokenResponse(string $accessToken, string $refreshToken): mixed
    {
        return  [
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type' => 'bearer',
            'expires_in' => Auth::factory()->getTTL() * 60,
        ];
    }
}

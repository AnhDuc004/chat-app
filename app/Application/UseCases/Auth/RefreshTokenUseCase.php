<?php

namespace App\Application\UseCases\Auth;

use App\Application\Services\AuthServiceInterface;
use App\Helpers\DomainException;

class RefreshTokenUseCase
{
    public function __construct(private AuthServiceInterface $authService) {}

    public function execute(string $token): mixed
    {

        $errors = config('constparam.errors');

        $refTokenEntity = $this->authService->findValidRefreshToken($token);

        if (!$refTokenEntity) {
            throw new DomainException($errors['INVALID_REFRESH_TOKEN']['message'], $errors['INVALID_REFRESH_TOKEN']['status']);;
        }

        $this->authService->revokeRefTokenByUserId($refTokenEntity->getUserId());
        $accToken = $this->authService->createAccessToken($refTokenEntity->getUserId());
        $refToken = $this->authService->createRefToken($refTokenEntity->getUserId());

        return $this->authService->createTokenResponse($accToken, $refToken);
    }
}

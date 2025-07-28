<?php

namespace App\Application\UseCases\Auth;

use App\Application\Services\AuthServiceInterface;
use App\Application\Services\UserServiceInterface;
use App\Helpers\DomainException;

class LoginUseCase
{
    public function __construct(private UserServiceInterface $userService, private AuthServiceInterface $authService) {}

    public function execute(array $data): mixed
    {
        $errors = config('constparam.errors');

        $user = $this->userService->findByEmail($data['email']);

        if (!$user || !$this->authService->checkPassword($data['password'], $user->getPasswordHash())) {
            throw new DomainException(
                $errors['LOGIN_FAILED']['message'],
                $errors['LOGIN_FAILED']['status'],
                [
                    'email'    => [$errors['LOGIN_FAILED']['message']],
                    'password' => [$errors['LOGIN_FAILED']['message']],
                ]
            );
        }

        // revoked refresh token
        $this->authService->revokeRefTokenByUserId($user->getId());
        $accToken = $this->authService->createAccessToken($user->getId());
        $refToken = $this->authService->createRefToken($user->getId());
        // Save refresh token

        return $this->authService->createTokenResponse($accToken, $refToken);
    }
}

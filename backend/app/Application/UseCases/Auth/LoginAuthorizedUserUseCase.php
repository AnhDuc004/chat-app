<?php

namespace App\Application\UseCases\Auth;

use App\Application\Services\UserServiceInterface;
use App\Helpers\DomainException;
use App\Infrastructure\Services\AuthService;

class LoginAuthorizedUserUseCase
{
    public function __construct(private UserServiceInterface $userService, private AuthService $authService) {}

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

        $roles = $user->getRoles();

        if (!in_array('Admin', $roles) && !in_array('Provider', $roles)) {
            throw new DomainException(
                $errors['FORBIDDEN']['message'],
                $errors['FORBIDDEN']['status']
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

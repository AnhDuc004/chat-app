<?php

namespace App\Application\UseCases\Auth;

use App\Application\Services\UserServiceInterface;

class RegisterUseCase
{

    public function __construct(private UserServiceInterface $userService) {}

    public function execute(array $data): void
    {
        $this->userService->createUser($data);
    }
}

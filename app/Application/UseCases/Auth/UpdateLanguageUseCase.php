<?php

namespace App\Application\UseCases\Auth;

use App\Application\Services\AuthServiceInterface;
use App\Domain\Repositories\UserRepositoryInterface;

class UpdateLanguageUseCase
{
    public function __construct(
        protected AuthServiceInterface $authService,
        protected UserRepositoryInterface $userRepo
    ) {}

    public function execute(array $data): void
    {
        $user = $this->authService->getCurrentUser();
        $this->userRepo->updateLanguage($user->getId(), $data['language']);
    }
}

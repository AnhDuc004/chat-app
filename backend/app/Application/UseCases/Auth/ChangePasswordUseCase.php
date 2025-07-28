<?php

namespace App\Application\UseCases\Auth;

use App\Application\Services\AuthServiceInterface;
use App\Domain\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use App\Helpers\DomainException;

class ChangePasswordUseCase
{
    public function __construct(
        protected AuthServiceInterface $authService,
        protected UserRepositoryInterface $userRepo
    ) {}

    public function execute(array $data): void
    {
        $user = $this->authService->getCurrentUser();

        if (!Hash::check($data['old_password'], $user->getPasswordHash())) {
            throw new DomainException('Mật khẩu cũ không đúng', 400);
        }

        $user->setPasswordHash(Hash::make($data['new_password']));
        $this->userRepo->updatePassword($user->getId(), $user->getPasswordHash());
    }
}

<?php

namespace App\Application\UseCases\Admin\UserManage;

use App\Application\Services\UserManageServiceInterface;
use App\Domain\Entities\UserEntity;
use App\Helpers\DomainException;

class UpdateUserUseCase
{
    public function __construct(
        protected UserManageServiceInterface $userManageService
    ) {}

    public function execute(int $id, array $data): UserEntity
    {
        $errors = config('constparam.errors');

        $user = $this->userManageService->getUserById($id);
        if (!$user) {
            throw new DomainException($errors['USER_NOT_FOUND']['message'], $errors['USER_NOT_FOUND']['status']);
        }
        $updatedUser = $this->userManageService->updateUser($id, $data);

        if (!$updatedUser) {
            throw new DomainException($errors['USER_UPDATE_FAILED']['message'], $errors['USER_UPDATE_FAILED']['status']);
        }

        return $updatedUser;
    }
}

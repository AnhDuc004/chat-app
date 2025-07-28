<?php 

namespace App\Application\UseCases\Admin\UserManage;

use App\Application\Services\UserManageServiceInterface;
use App\Domain\Entities\UserEntity;

class CreateUserUseCase
{
    public function __construct(
        protected UserManageServiceInterface $userManageService
    ) {}

    public function execute(array $data): UserEntity
    {
        return $this->userManageService->createUser($data);
    }
}
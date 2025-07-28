<?php

namespace App\Application\UseCases\Client\Profile;

use App\Application\Services\UserServiceInterface;
use App\Domain\Entities\UserEntity;
use App\Helpers\DomainException;

class ViewProfileUseCase
{
    public function __construct(
        protected UserServiceInterface $userServiceInterface
    ) {}

    public function execute(): ?UserEntity
    {
        $authUser = $this->userServiceInterface->getProfileClient();
        return $authUser;
    }
}

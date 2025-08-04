<?php

namespace App\Application\UseCases\Client\Profile;

use App\Domain\Entities\UserEntity;
use App\Domain\Repositories\UserManageRepositoryInterface;
use App\Helpers\DomainException;
use Illuminate\Database\Eloquent\Collection;

class SearchByEmailUseCase
{
    public function __construct(
        protected UserManageRepositoryInterface $userManageRepository
    ) {}

    public function execute(string $query, int $limit = 10): Collection
    {
        return $this->userManageRepository->searchByEmail($query, $limit);
    }
}

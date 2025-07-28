<?php

namespace App\Application\UseCases\Client\ProviderProfile;

use App\Application\Services\AuthServiceInterface;
use App\Application\Services\ProviderProfileServiceInterface;
use App\Helpers\DomainException;

class ProviderProfileUseCase
{
    public function __construct(
        private AuthServiceInterface $authService,
        private ProviderProfileServiceInterface $providerService
    ) {}

    public function registerAsProvider(array $data): void
    {
        $userEntity = $this->authService->getCurrentUser();

        $providerEntity = $this->providerService->getProviderProfileByUserId($userEntity->getId());

        if ($providerEntity) {
            if ($providerEntity->getStatus() === 'pending') {
                throw new DomainException(
                    config('constparam.errors.PROVIDER_PENDING_APPROVAL.message'),
                    config('constparam.errors.PROVIDER_PENDING_APPROVAL.status')
                );
            }

            if ($providerEntity->getStatus() === 'approved') {
                throw new DomainException(
                    config('constparam.errors.PROVIDER_ALREADY_REGISTERED.message'),
                    config('constparam.errors.PROVIDER_ALREADY_REGISTERED.status')
                );
            }
        }

        $data['user_id'] = $userEntity->getId();

        $this->providerService->registerAsProvider($data);
    }

    public function getProviderInfo(): mixed
    {
        $userEntity = $this->authService->getCurrentUser();

        $providerEntity = $this->providerService->getProviderInfoForClient($userEntity->getId());

        if (!$providerEntity) {
            return null;
        }

        return $providerEntity->toArray();
    }
}

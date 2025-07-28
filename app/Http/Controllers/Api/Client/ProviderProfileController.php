<?php

namespace App\Http\Controllers\Api\Client;

use App\Application\UseCases\Client\ProviderProfile\ProviderProfileUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use App\Http\Requests\Client\RegisterProviderRequest;

class ProviderProfileController
{

    public function __construct(private ProviderProfileUseCase $providerUC) {}

    public function registerAsProvider(RegisterProviderRequest $request)
    {
        try {
            $data = $request->validated();
            $this->providerUC->registerAsProvider($data);

            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getProviderInfo()
    {
        try {
            $data = $this->providerUC->getProviderInfo();
            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
}

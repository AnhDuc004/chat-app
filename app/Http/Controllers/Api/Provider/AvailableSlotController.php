<?php

namespace App\Http\Controllers\Api\Provider;

use App\Application\UseCases\Client\GetAvailableSlotsUseCase;
use App\Application\UseCases\Provider\GetAvailableSlotsUseCase as ProviderGetAvailableSlotsUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use Illuminate\Http\Request;

class AvailableSlotController
{
    public function __construct(
        protected ProviderGetAvailableSlotsUseCase $useCase
    ) {}

    public function get(Request $request, $providerId)
    {
        try {
            $date = $request['date'];
            if (!$date) {
                return ApiResponse::fail('Missing date', 400);
            }

            $slots = $this->useCase->execute($providerId, $date);
            return ApiResponse::success(array_values($slots));
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
}

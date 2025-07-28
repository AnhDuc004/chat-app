<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Application\Services\ProviderProfileServiceInterface;
use App\Application\UseCases\Admin\ProviderManage\ProviderManageUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use Illuminate\Http\JsonResponse;

class ProviderManageController extends Controller
{
    public function __construct(
        private ProviderManageUseCase $providerManageUC
    ) {}

    public function getApprovedProviders()
    {
        try {
            $data = $this->providerManageUC->getApprovedProviders();
            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }


    public function getPendingProviders()
    {
        try {
            $data = $this->providerManageUC->getPendingProviders();
            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function getRejectedProviders()
    {
        try {
            $data = $this->providerManageUC->getRejectedProviders();
            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function approveProvider($id)
    {
        try {
            $this->providerManageUC->approveProvider($id);
            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function rejectProvider($id)
    {
        try {
            $this->providerManageUC->rejectProvider($id);
            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
}

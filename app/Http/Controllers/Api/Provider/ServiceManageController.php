<?php

namespace App\Http\Controllers\Api\Provider;

use App\Application\UseCases\Provider\ServiceManageUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use App\Http\Requests\Provider\Service\CreateServiceRequest;
use App\Http\Requests\Provider\Service\EditServiceRequest;
use Illuminate\Http\Request;

class ServiceManageController
{
    public function __construct(private ServiceManageUseCase $serviceManageUC) {}

    public function getAllService(Request $request)
    {
        try {
            $perPage = (int) $request->query('per_page', 10);
            $page = (int) $request->query('page', 1);
            $filters = array_filter([
                'provider_id' => $request->query('provider_id'),
                'category_id' => $request->query('category_id'),
                'is_active' => $request->query('is_active'),
                'price' => $request->query('price'),

            ], fn($v) => !is_null($v));
            $search = $request->query('search');

            $data = $this->serviceManageUC->getAllService($perPage, $page, $filters, $search);
            return ApiResponse::success($data);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function createService(CreateServiceRequest $request)
    {
        try {
            $data = $request->validated();
            if ($request->hasFile('image_url')) {
                $data['image_file'] = $request->file('image_url');
            }
            return ApiResponse::success($this->serviceManageUC->createService($data));
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
    public function editService(EditServiceRequest $request, int $id)
    {
        try {
            $data = $request->validated();
            if ($request->hasFile('image_url')) {
                $data['image_file'] = $request->file('image_url');
            }
            $this->serviceManageUC->editService($data, $id);

            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
}

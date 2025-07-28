<?php

namespace App\Http\Controllers\Api\Provider;

use App\Application\UseCases\Provider\ProviderScheduleUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use App\Http\Requests\Provider\CreateProviderScheduleRequest;
use App\Http\Requests\Provider\UpdateProviderScheduleRequest;
use Illuminate\Http\Request;

class ProviderScheduleController
{
    public function __construct(private ProviderScheduleUseCase $useCase) {}


    public function getAll()
    {
        $data = array_map(fn($r) => $r->toArray(), $this->useCase->list());

        return ApiResponse::success($data);
    }

    public function getById($id)
    {
        try {
            $data = $this->useCase->getById($id);
            return ApiResponse::success($data->toArray());
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function add(CreateProviderScheduleRequest $request)
    {
        try {
            $data = $request->validated();
            $result = $this->useCase->create($data);
            return ApiResponse::success($result->toArray());
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function update($id, UpdateProviderScheduleRequest $request)
    {
        try {
            $result = $this->useCase->update($id, $request->validated());
            return ApiResponse::success($result->toArray());
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function delete($id)
    {
        try {
            $this->useCase->delete($id);
            return ApiResponse::success();
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
}

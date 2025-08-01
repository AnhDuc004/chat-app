<?php

namespace App\Http\Controllers\Api;

use App\Application\UseCases\Presence\GetAllUserPresenceUseCase;
use App\Application\UseCases\Presence\GetPresenceUseCase;
use App\Application\UseCases\Presence\UpdatePresenceUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use App\Http\Requests\UpdatePresenceRequest;

class PresenceController
{
    public function __construct(
        private UpdatePresenceUseCase $updatePresence,
        private GetPresenceUseCase $getPresence,
        private GetAllUserPresenceUseCase $getAllPresence
    ) {}

    public function update(UpdatePresenceRequest $request)
    {
        try {
            $data = $request->validated();

            $presence = $this->updatePresence->execute($data['status'], $data['custom_message'] ?? null);
            return ApiResponse::success($presence->toArray());
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getCode());
        }
    }

    public function show()
    {
        try {
            $presence = $this->getPresence->execute();
            return ApiResponse::success($presence->toArray());
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getCode());
        }
    }

    public function index()
    {
        try {
            $all = $this->getAllPresence->execute();
            return ApiResponse::success($all);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getCode());
        }
    }
}

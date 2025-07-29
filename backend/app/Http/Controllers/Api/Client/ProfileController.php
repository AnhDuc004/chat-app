<?php

namespace App\Http\Controllers\Api\Client;

use App\Application\UseCases\Client\Profile\SearchByEmailUseCase;
use App\Application\UseCases\Client\Profile\UpdateProfileUseCase;
use App\Application\UseCases\Client\Profile\ViewProfileUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use App\Http\Requests\Profile\SearchByEmailRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use Illuminate\Support\Facades\Log;

class ProfileController
{

    public function __construct(
        private ViewProfileUseCase $viewProfileUseCase,
        private UpdateProfileUseCase $updateProfileUC,
        private SearchByEmailUseCase $searchByEmailUseCase

    ) {}

    public function showProfile()
    {
        try {
            $user = $this->viewProfileUseCase->execute();
            return ApiResponse::success($user->toArray());
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        try {
            $data = $request->validated();

            $profileImg = $request->file('avatar');
            $user = $this->updateProfileUC->execute($data, $profileImg);

            return ApiResponse::success($user);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }

    public function searchByEmail(SearchByEmailRequest $request)
    {
        try {
            $query = $request->query('query');
            $user = $this->searchByEmailUseCase->execute($query, 10);
            return ApiResponse::success($user->toArray());
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
}

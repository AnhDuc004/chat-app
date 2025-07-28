<?php

namespace App\Http\Controllers\Api\Client;

use App\Application\UseCases\Client\Profile\UpdateProfileUseCase;
use App\Application\UseCases\Client\Profile\ViewProfileUseCase;
use App\Helpers\ApiResponse;
use App\Helpers\DomainException;
use App\Http\Requests\Client\UpdateProfileRequest;

class ProfileController
{

    public function __construct(
        private ViewProfileUseCase $viewProfileUseCase,
        private UpdateProfileUseCase $updateProfileUC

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

            $profileImg = $request->file('profile_img');
            $user = $this->updateProfileUC->execute($data, $profileImg);

            return ApiResponse::success($user);
        } catch (DomainException $e) {
            return ApiResponse::fail($e->getMessage(), $e->getStatusCode());
        }
    }
}

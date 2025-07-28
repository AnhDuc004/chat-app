<?php

namespace App\Application\UseCases\Client\Profile;

use App\Application\Services\StorageServiceInterface;
use App\Application\Services\UserServiceInterface;
use Illuminate\Http\UploadedFile;

class UpdateProfileUseCase
{
    public function __construct(
        protected UserServiceInterface $userService,
        protected StorageServiceInterface $storageService,

    ) {}

    public function execute(array $data, ?UploadedFile $profileImg = null): array
    {
        $user = $this->userService->getProfileClient();

        if ($profileImg) {
            $oldImg = $user->getProfileImg();
            $newFilename = $this->storageService->storeProfileImage(
                $profileImg,
                'profile_images',
                $oldImg
            );
            $data['profile_img'] = $newFilename;
        }

        $this->userService->updateUser($user->getId(), $data);

        $updatedUser = $this->userService->findById($user->getId());

        return $updatedUser->toArray();
    }
}

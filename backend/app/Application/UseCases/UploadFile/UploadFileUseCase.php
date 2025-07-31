<?php

namespace App\Application\UseCases\UploadFile;

use App\Application\Services\AuthServiceInterface;
use App\Domain\Entities\UploadedFileEntity;
use App\Domain\Repositories\UploadedFileRepositoryInterface;

class UploadFileUseCase
{
    public function __construct(
        protected UploadedFileRepositoryInterface $fileRepo,
        protected AuthServiceInterface $authService
    ) {}

    public function execute(array $data): UploadedFileEntity
    {
        $data['uploaded_by'] = $this->authService->getCurrentUser()->getId();
        return $this->fileRepo->store($data);
    }
}

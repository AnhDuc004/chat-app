<?php

namespace App\Application\Services;

use Illuminate\Http\UploadedFile;

interface StorageServiceInterface
{
    public function storeImage(UploadedFile $file, string $folder, ?string $oldFilename = null, string $prefix = 'image_'): string;
    public function storeProfileImage(UploadedFile $file, string $folder, ?string $oldFilename = null): ?string;
}

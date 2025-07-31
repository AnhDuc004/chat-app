<?php

namespace App\Infrastructure\Services;

use App\Application\Services\FileUploadServiceInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;


class FileUploadService implements FileUploadServiceInterface
{
    public function upload(UploadedFile $file): array
    {
        $path = $file->store('uploads', 'public');

        return [
            'file_path' => Storage::url($path),
            'file_type' => $file->getClientMimeType(),
            'original_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
        ];
    }
}

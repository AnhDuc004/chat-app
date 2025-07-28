<?php

namespace App\Infrastructure\Services;

use App\Application\Services\StorageServiceInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class StorageService implements StorageServiceInterface
{
    const PATH_IMG = 'public';

    /**
     * Store image file to given folder, delete old file if exists
     */
    public function storeImage(
        UploadedFile $file,
        string $folder,
        ?string $oldFilename = null,
        string $prefix = 'image_'
    ): string {
        if ($oldFilename && Storage::disk(self::PATH_IMG)->exists($folder . '/' . $oldFilename)) {
            Storage::disk(self::PATH_IMG)->delete($folder . '/' . $oldFilename);
        }

        $filename = uniqid($prefix, true) . '.' . $file->getClientOriginalExtension();
        $file->storeAs($folder, $filename, self::PATH_IMG);

        return $filename;
    }

    /**
     * Backward compatibility: for profile images specifically
     */
    public function storeProfileImage(UploadedFile $file, string $folder, ?string $oldFilename = null): string
    {
        return $this->storeImage($file, $folder, $oldFilename, 'profile_');
    }
}

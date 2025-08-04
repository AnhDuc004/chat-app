<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Application\UseCases\UploadFile\UploadFileUseCase;
use Illuminate\Support\Facades\Storage;

class FileUploadController
{
    public function __construct(protected UploadFileUseCase $useCase) {}

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,png,jpeg,mp4,gif,pdf|max:20480',
            'type' => 'required|in:image,video,emoji,pdf'
        ]);

        $file = $request->file('file');
        $path = $file->store('uploads/messages');

        $fileEntity = $this->useCase->execute([
            'type'          => $request->type,
            'original_name' => $file->getClientOriginalName(),
            'path'          => $path,
            'mime_type'     => $file->getClientMimeType(),
        ]);

        return response()->json([
            'file_id' => $fileEntity->id,
            'url'     => $fileEntity->getUrl()
        ]);
    }
}

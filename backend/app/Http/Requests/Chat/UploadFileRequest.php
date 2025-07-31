<?php

namespace App\Http\Requests\Chat;

use App\Http\Requests\BaseFormRequest;

class UploadFileRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'file' => 'required|file|max:51200|mimes:jpg,jpeg,png,gif,mp4,webm,mov',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

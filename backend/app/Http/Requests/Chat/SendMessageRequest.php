<?php

namespace App\Http\Requests\Chat;

use App\Http\Requests\BaseFormRequest;

class SendMessageRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'room_id' => 'required|integer|exists:rooms,id',
            'content' => 'required|string',
            'type' => 'nullable|string|in:text,image,file,pdf,video,emoji',
            'metadata' => 'nullable|array',
        ];
    }
}

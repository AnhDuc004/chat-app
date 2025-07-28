<?php

namespace App\Http\Requests\Chat;

use App\Http\Requests\BaseFormRequest;

class UpdateMessageStatusRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'message_ids' => ['required', 'array', 'min:1'],
            'message_ids.*' => ['integer', 'exists:chat_messages,id'],
        ];
    }
}

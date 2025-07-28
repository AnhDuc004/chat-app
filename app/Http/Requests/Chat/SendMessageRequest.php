<?php

namespace App\Http\Requests\Chat;

use App\Http\Requests\BaseFormRequest;

class SendMessageRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'receiver_id'     => 'required|integer|exists:users,id',
            'message'         => 'required_without:attachment_url|string',
            'attachment_url'  => 'required_without:message|nullable|string|max:500',
            'message_type'    => 'nullable|in:text,image,file',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

<?php

namespace App\Http\Requests\Chat;

use App\Http\Requests\BaseFormRequest;

class UpdateMessageRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => 'required|integer|exists:messages,id',
            'content' => 'required|string|max:1000',
        ];
    }
}

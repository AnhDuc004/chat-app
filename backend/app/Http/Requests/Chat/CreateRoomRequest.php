<?php

namespace App\Http\Requests\Chat;

use App\Http\Requests\BaseFormRequest;

class CreateRoomRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'user_ids' => 'nullable|array|min:1',
            'user_ids.*' => 'exists:users,id',
            'type' => 'nullable|in:private,group',
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

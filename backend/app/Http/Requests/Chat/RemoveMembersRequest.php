<?php

namespace App\Http\Requests\Chat;

use App\Http\Requests\BaseFormRequest;

class RemoveMembersRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

<?php

namespace App\Http\Requests\Client;

use App\Http\Requests\BaseFormRequest;

class UpdateProfileRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'first_name' => ['nullable', 'string', 'max:125'],
            'last_name' => ['nullable', 'string', 'max:125'],
            'phone' => ['nullable', 'string', 'max:20'],
            'profile_img' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

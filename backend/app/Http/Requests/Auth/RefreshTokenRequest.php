<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseFormRequest;

class RefreshTokenRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'refresh_token' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'refresh_token.required' => 'Refresh token là bắt buộc',
            'refresh_token.string'   => 'Refresh token phải là chuỗi ký tự',
        ];
    }
}

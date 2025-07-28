<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseFormRequest;

class LoginRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Vui lòng nhập email',
            'email.email'   => 'Email không hợp lệ',
            'password.required' => 'Vui lòng nhập mật khẩu',
            'password.string'   => 'Mật khẩu không hợp lệ',
            'password.min'      => 'Mật khẩu phải có ít nhất :min ký tự',
        ];
    }
}

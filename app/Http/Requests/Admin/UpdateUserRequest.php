<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\BaseFormRequest;

class UpdateUserRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'first_name' => 'nullable|string|max:100',
            'last_name' => 'nullable|string|max:100',
            'email' => 'nullable|email|unique:users,email,' . $this->route('id'),
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6'

        ];
    }

    public function messages(): array
    {
        return [
            'first_name.nullable' => 'Vui lòng nhập tên',
            'last_name.nullable' => 'Vui lòng nhập họ',
            'email.nullable' => 'Vui lòng nhập email',
            'email.email' => 'Email không hợp lệ',
            'email.unique' => 'Email đã được sử dụng',
            'password.nullable' => 'Vui lòng nhập mật khẩu',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

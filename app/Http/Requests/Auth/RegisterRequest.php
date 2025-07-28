<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'first_name' => 'nullable|string|max:100',
            'last_name' => 'nullable|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:125|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|max:125|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'bio' => 'nullable|string',
            'status' => ['nullable', Rule::in(['active', 'inactive', 'pending', 'banned'])],
        ];
    }
}

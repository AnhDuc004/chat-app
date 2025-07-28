<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\BaseFormRequest;

class AssignRoleRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'roles' => 'array',
            'roles.*' => 'string|exists:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|exists:permissions,name',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

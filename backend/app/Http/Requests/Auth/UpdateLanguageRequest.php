<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseFormRequest;

class UpdateLanguageRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'language' => ['required', 'in:vi,en'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

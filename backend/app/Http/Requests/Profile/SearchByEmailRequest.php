<?php

namespace App\Http\Requests\Profile;

use App\Http\Requests\BaseFormRequest;

class SearchByEmailRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'query' => 'nullable|string'
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

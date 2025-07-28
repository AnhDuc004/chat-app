<?php

namespace App\Http\Requests\Client;

use App\Http\Requests\BaseFormRequest;

class AddFavoriteRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'service_id' => ['required', 'exists:services,id'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

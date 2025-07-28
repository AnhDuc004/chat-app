<?php

namespace App\Http\Requests\Client;

use App\Http\Requests\BaseFormRequest;

class DeleteFavoriteRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'service_id' => 'required|integer|exists:services,id',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

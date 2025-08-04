<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseFormRequest;

class UpdatePresenceRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'status' => 'required|in:online,away,busy,invisible,offline',
            'custom_message' => 'nullable|string|max:255',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

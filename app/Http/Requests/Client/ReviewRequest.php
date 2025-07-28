<?php

namespace App\Http\Requests\Client;

use App\Http\Requests\BaseFormRequest;

class ReviewRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'appointment_id' => 'required|exists:appointments,id',
            'client_id'      => 'required|exists:users,id',
            'provider_id'    => 'required|exists:users,id',
            'service_id'     => 'required|exists:services,id',
            'rating'         => 'required|integer|min:1|max:5',
            'comment'        => 'nullable|string',
            'is_anonymous'   => 'boolean',
        ];
    }
}

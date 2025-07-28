<?php

namespace App\Http\Requests;


class CancelAppointmentRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cancellation_reason' => 'required|string|max:255',
        ];
    }
}

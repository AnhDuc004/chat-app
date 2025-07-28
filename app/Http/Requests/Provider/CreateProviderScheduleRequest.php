<?php

namespace App\Http\Requests\Provider;

use App\Http\Requests\BaseFormRequest;

class CreateProviderScheduleRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'provider_id' => 'required|exists:users,id',
            'day_of_week' => 'required|integer|between:0,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'break_start_time' => 'nullable|date_format:H:i',
            'break_end_time' => 'nullable|date_format:H:i|after:break_start_time',
            'is_active' => 'boolean',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

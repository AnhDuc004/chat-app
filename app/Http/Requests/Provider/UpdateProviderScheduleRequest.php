<?php

namespace App\Http\Requests\Provider;

use App\Http\Requests\BaseFormRequest;

class UpdateProviderScheduleRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'day_of_week' => 'sometimes|integer|between:0,6',
            'start_time' => 'sometimes|date_format:H:i',
            'end_time' => 'sometimes|date_format:H:i|after:start_time',
            'break_start_time' => 'nullable|date_format:H:i',
            'break_end_time' => 'nullable|date_format:H:i|after:break_start_time',
            'is_active' => 'sometimes|boolean',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

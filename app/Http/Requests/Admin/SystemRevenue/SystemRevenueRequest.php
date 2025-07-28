<?php

namespace App\Http\Requests\Admin\SystemRevenue;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;

class SystemRevenueRequest extends FormRequest
{
    private const FAILED_MESSAGE = 'Failed';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'search_appointment_id' => ['nullable', 'integer', 'min:1'],
            'search_provider_name' => ['nullable', 'string', 'max:255'],
            'sort_by' => ['nullable', 'string', 'in:id,revenue_date,commission_amount,commission_rate,appointment_amount,appointment_id,provider_full_name'],
            'sort_order' => ['nullable', 'string', 'in:asc,desc'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date'],
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => self::FAILED_MESSAGE,
            'errors'  => $validator->errors(),
            'data'    => null,
            'status_code' => Response::HTTP_UNPROCESSABLE_ENTITY,
        ], Response::HTTP_UNPROCESSABLE_ENTITY));
    }
} 
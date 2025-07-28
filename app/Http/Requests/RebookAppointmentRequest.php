<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;

class RebookAppointmentRequest extends FormRequest
{
    private const FAILED_MESSAGE = 'Failed';
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'appointment_date' => 'required|date|after:now',
            'appointment_time' => 'required|string|after:now',
            'end_time' => 'required|string|after:now',
            'promotion_code' => 'nullable|string',
        ];
    }
}

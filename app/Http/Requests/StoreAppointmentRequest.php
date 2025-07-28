<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;

class StoreAppointmentRequest extends FormRequest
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
            'provider_id' => 'required|exists:users,id',
            'service_id' => 'required|exists:services,id',
            'promotion_code' => 'nullable|string|exists:promotions,code',

            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i:s',
            'end_time' => 'required|date_format:H:i:s|after:appointment_time',

            'status' => 'in:pending,confirmed,completed,cancelled,no_show',

            'notes' => 'nullable|string',
            'provider_notes' => 'nullable|string',

            'discount_amount' => 'nullable|numeric|min:0',

            'payment_status' => 'in:pending,paid,refunded,failed',
            'payment_method' => 'nullable|string|max:50',
            'payment_transaction_id' => 'nullable|string|max:255',

            'cancelled_at' => 'nullable|date',
            'cancelled_by' => 'nullable|exists:users,id',
            'cancellation_reason' => 'nullable|string',
        ];
    }
    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => self::FAILED_MESSAGE,
            'errors'  => $validator->errors(),
            'data'    => null,
            'status_code' => Response::HTTP_UNPROCESSABLE_ENTITY
        ], Response::HTTP_UNPROCESSABLE_ENTITY));
    }
}

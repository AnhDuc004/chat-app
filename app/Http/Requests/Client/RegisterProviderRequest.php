<?php

namespace App\Http\Requests\Client;

use App\Http\Requests\BaseFormRequest;

class RegisterProviderRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'business_name'         => 'required|string|max:255',
            'business_description'  => 'nullable|string',
            'business_address'      => 'nullable|string',
            'business_phone'        => 'nullable|string|max:20',
            'business_email'        => 'nullable|email|max:255',
            'business_website'      => 'nullable|url|max:255',
            'business_license'      => 'nullable|string|max:255',
            'tax_number'            => 'nullable|string|max:50',
            'commission_rate'       => 'nullable|numeric|min:0|max:100',
        ];
    }
}

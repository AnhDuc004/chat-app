<?php

namespace App\Http\Requests\Admin\Invoice;

use App\Http\Requests\BaseFormRequest;

class ExportInvoiceRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'invoice_id' => 'required|exists:invoices,id',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

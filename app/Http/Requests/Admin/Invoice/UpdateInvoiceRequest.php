<?php

namespace App\Http\Requests\Admin\Invoice;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize()
    {
        return true; // hoặc kiểm tra quyền admin
    }

    public function rules()
    {
        $invoiceId = $this->route('id');
        
        return [
            'provider_id' => 'sometimes|required|integer|exists:users,id',
            'invoice_number' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('provider_invoices', 'invoice_number')->ignore($invoiceId)
            ],
            'invoice_date' => 'sometimes|required|date',
            'due_date' => 'sometimes|required|date|after_or_equal:invoice_date',
            'period_start' => 'sometimes|required|date',
            'period_end' => 'sometimes|required|date|after_or_equal:period_start',
            'total_appointments' => 'sometimes|required|integer|min:0',
            'gross_revenue' => 'sometimes|required|numeric|min:0',
            'commission_amount' => 'sometimes|required|numeric|min:0',
            'net_amount' => 'sometimes|required|numeric|min:0',
            'status' => 'sometimes|required|string|in:draft,sent,paid,overdue',
            'paid_at' => 'sometimes|nullable|date',
        ];
    }

    public function messages()
    {
        return [
            'provider_id.required' => 'Provider ID là bắt buộc',
            'provider_id.exists' => 'Provider không tồn tại',
            'invoice_number.required' => 'Số hóa đơn là bắt buộc',
            'invoice_number.unique' => 'Số hóa đơn đã tồn tại',
            'invoice_date.required' => 'Ngày hóa đơn là bắt buộc',
            'due_date.required' => 'Ngày đến hạn là bắt buộc',
            'due_date.after_or_equal' => 'Ngày đến hạn phải sau hoặc bằng ngày hóa đơn',
            'period_start.required' => 'Ngày bắt đầu kỳ là bắt buộc',
            'period_end.required' => 'Ngày kết thúc kỳ là bắt buộc',
            'period_end.after_or_equal' => 'Ngày kết thúc kỳ phải sau hoặc bằng ngày bắt đầu',
            'total_appointments.required' => 'Tổng số cuộc hẹn là bắt buộc',
            'total_appointments.min' => 'Tổng số cuộc hẹn phải lớn hơn hoặc bằng 0',
            'gross_revenue.required' => 'Doanh thu gộp là bắt buộc',
            'gross_revenue.min' => 'Doanh thu gộp phải lớn hơn hoặc bằng 0',
            'commission_amount.required' => 'Số tiền hoa hồng là bắt buộc',
            'commission_amount.min' => 'Số tiền hoa hồng phải lớn hơn hoặc bằng 0',
            'net_amount.required' => 'Số tiền ròng là bắt buộc',
            'net_amount.min' => 'Số tiền ròng phải lớn hơn hoặc bằng 0',
            'status.required' => 'Trạng thái là bắt buộc',
            'status.in' => 'Trạng thái không hợp lệ',
        ];
    }
}

<?php

namespace App\Http\Requests\Admin\Invoice;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceStatusRequest extends FormRequest
{
    public function authorize()
    {
        return true; // hoặc kiểm tra quyền admin
    }

    public function rules()
    {
        return [
            'status' => 'required|string|in:draft,sent,paid,overdue',
            'paid_at' => 'nullable|date|required_if:status,paid',
        ];
    }

    public function messages()
    {
        return [
            'status.required' => 'Trạng thái là bắt buộc',
            'status.in' => 'Trạng thái phải là một trong các giá trị: draft, sent, paid, overdue',
            'paid_at.required_if' => 'Thời gian thanh toán là bắt buộc khi trạng thái là paid',
            'paid_at.date' => 'Thời gian thanh toán phải đúng định dạng ngày tháng',
        ];
    }
}

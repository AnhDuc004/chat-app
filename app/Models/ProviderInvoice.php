<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="ProviderInvoice",
 *     required={"provider_id", "invoice_number", "invoice_date", "due_date", "period_start", "period_end", "total_appointments", "gross_revenue", "commission_amount", "net_amount"},
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="provider_id", type="integer"),
 *     @OA\Property(property="invoice_number", type="string"),
 *     @OA\Property(property="invoice_date", type="string", format="date"),
 *     @OA\Property(property="due_date", type="string", format="date"),
 *     @OA\Property(property="period_start", type="string", format="date"),
 *     @OA\Property(property="period_end", type="string", format="date"),
 *     @OA\Property(property="total_appointments", type="integer"),
 *     @OA\Property(property="gross_revenue", type="number"),
 *     @OA\Property(property="commission_amount", type="number"),
 *     @OA\Property(property="net_amount", type="number"),
 *     @OA\Property(property="status", type="string"),
 *     @OA\Property(property="paid_at", type="string", format="date-time"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class ProviderInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider_id',
        'invoice_number',
        'invoice_date',
        'due_date',
        'period_start',
        'period_end',
        'total_appointments',
        'gross_revenue',
        'commission_amount',
        'net_amount',
        'status',
        'paid_at'
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
        'period_start' => 'date',
        'period_end' => 'date',
        'paid_at' => 'datetime',
        'gross_revenue' => 'float',
        'commission_amount' => 'float',
        'net_amount' => 'float'
    ];

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id', 'id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'invoice_id');
    }
}

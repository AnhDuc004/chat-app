<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="Invoice",
 *     required={"invoice_id", "appointment_id", "service_name", "appointment_date", "amount", "commission_rate", "commission_amount"},
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="invoice_id", type="integer"),
 *     @OA\Property(property="appointment_id", type="integer"),
 *     @OA\Property(property="service_name", type="string"),
 *     @OA\Property(property="appointment_date", type="string", format="date"),
 *     @OA\Property(property="amount", type="number"),
 *     @OA\Property(property="commission_rate", type="number"),
 *     @OA\Property(property="commission_amount", type="number")
 * )
 */
class Invoice extends Model
{
    use HasFactory;
    protected $table = 'invoice';


    protected $fillable = [
        'invoice_id',
        'appointment_id',
        'service_name',
        'appointment_date',
        'amount',
        'commission_rate',
        'commission_amount'
    ];

    public $timestamps = false;

    public function invoice()
    {
        return $this->belongsTo(ProviderInvoice::class, 'invoice_id');
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class, 'appointment_id');
    }
}

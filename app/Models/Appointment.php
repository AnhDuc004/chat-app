<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $table = 'appointments';
    protected $fillable = [
        'provider_id',
        'client_id',
        'service_id',
        'appointment_date',
        'appointment_time',
        'end_time',
        'status',
        'notes',
        'provider_notes',
        'total_amount',
        'discount_amount',
        'commission_amount',
        'payment_status',
        'payment_method',
        'payment_transaction_id',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',
    ];

    protected $casts = [
        'appointment_date' => 'date:Y-m-d',
        'appointment_time' => 'string',
        'end_time' => 'string',
        'cancelled_at' => 'datetime',
        'total_amount' => 'float',
        'discount_amount' => 'float',
        'commission_amount' => 'float',
    ];

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id', 'id');
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function canceller()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class, 'appointment_id');
    }

    public function systemRevenue()
    {
        return $this->hasOne(SystemRevenue::class, 'appointment_id');
    }
    public function review()
    {
        return $this->hasOne(Review::class, 'appointment_id');
    }

    public function scopeOfProvider($query, $providerId)
    {
        return $query->where('provider_id', $providerId);
    }

    public function promotionUsage()
    {
        return $this->hasOne(PromotionUsage::class);
    }
}

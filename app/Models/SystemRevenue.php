<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="SystemRevenue",
 *     required={"appointment_id", "provider_id", "commission_amount", "commission_rate", "appointment_amount", "revenue_date"},
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="appointment_id", type="integer"),
 *     @OA\Property(property="provider_id", type="integer"),
 *     @OA\Property(property="commission_amount", type="number"),
 *     @OA\Property(property="commission_rate", type="number"),
 *     @OA\Property(property="appointment_amount", type="number"),
 *     @OA\Property(property="revenue_date", type="string", format="date"),
 *     @OA\Property(property="created_at", type="string", format="date-time")
 * )
 */
class SystemRevenue extends Model
{
    use HasFactory;

    protected $table = 'system_revenue';
    public $timestamps = false;

    protected $fillable = [
        'appointment_id',
        'provider_id',
        'commission_amount',
        'commission_rate',
        'appointment_amount',
        'revenue_date',
        'created_at',
    ];

    protected $casts = [
        'revenue_date' => 'date'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class, 'appointment_id');
    }

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    public function scopeFilterAppointmentId($query, $appointmentId)
    {
        if (!empty($appointmentId)) {
            $query->where('appointment_id', $appointmentId);
        }
        return $query;
    }

    public function scopeFilterProviderName($query, $providerName)
    {
        if (!empty($providerName)) {
            $query->whereHas('provider', function ($q) use ($providerName) {
                $q->whereRaw("CONCAT(COALESCE(first_name, ''), ' ', COALESCE(last_name, '')) LIKE ?", ['%' . $providerName . '%']);
            });
        }
        return $query;
    }

    public function scopeFilterDateRange($query, $from, $to)
    {
        if (!empty($from)) {
            $query->where('revenue_date', '>=', $from);
        }
        if (!empty($to)) {
            $query->where('revenue_date', '<=', $to);
        }
        return $query;
    }

    public function scopeSortByColumn($query, $sortBy, $sortOrder)
    {
        $sortColumnMap = [
            'id' => 'id',
            'revenue_date' => 'revenue_date',
            'commission_amount' => 'commission_amount',
            'commission_rate' => 'commission_rate',
            'appointment_amount' => 'appointment_amount',
            'appointment_id' => 'appointment_id',
            'provider_full_name' => 'provider_id'
        ];
        $sortColumn = $sortColumnMap[$sortBy] ?? 'id';
        if ($sortBy === 'provider_full_name') {
            $query->orderByRaw("(
                SELECT CONCAT(COALESCE(users.first_name, ''), ' ', COALESCE(users.last_name, ''))
                FROM users 
                WHERE users.id = system_revenue.provider_id
            ) {$sortOrder}");
        } else {
            $query->orderBy($sortColumn, $sortOrder);
        }
        return $query;
    }
}

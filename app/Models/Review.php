<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="Review",
 *     required={"appointment_id", "client_id", "provider_id", "service_id", "rating"},
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="appointment_id", type="integer"),
 *     @OA\Property(property="client_id", type="integer"),
 *     @OA\Property(property="provider_id", type="integer"),
 *     @OA\Property(property="service_id", type="integer"),
 *     @OA\Property(property="rating", type="integer"),
 *     @OA\Property(property="comment", type="string"),
 *     @OA\Property(property="is_anonymous", type="boolean"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'client_id',
        'provider_id',
        'service_id',
        'rating',
        'comment',
        'is_anonymous'
    ];

    protected $casts = [
        'is_anonymous' => 'boolean'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}

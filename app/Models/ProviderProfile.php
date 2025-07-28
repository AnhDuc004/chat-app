<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="ProviderProfile",
 *     required={"user_id", "business_name"},
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="user_id", type="integer"),
 *     @OA\Property(property="business_name", type="string"),
 *     @OA\Property(property="business_description", type="string"),
 *     @OA\Property(property="business_address", type="string"),
 *     @OA\Property(property="business_phone", type="string"),
 *     @OA\Property(property="business_email", type="string"),
 *     @OA\Property(property="business_website", type="string"),
 *     @OA\Property(property="business_license", type="string"),
 *     @OA\Property(property="tax_number", type="string"),
 *     @OA\Property(property="commission_rate", type="number", format="float"),
 *     @OA\Property(property="is_approved", type="boolean"),
 *     @OA\Property(property="approved_at", type="string", format="date-time"),
 *     @OA\Property(property="approved_by", type="integer"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class ProviderProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_name',
        'business_description',
        'business_address',
        'business_phone',
        'business_email',
        'business_website',
        'business_license',
        'tax_number',
        'commission_rate',
        'status',
        'is_approved',
        'approved_at',
        'approved_by',
        'is_rejected',
        'rejected_at',
        'rejected_by'
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'approved_at' => 'datetime',
        'is_rejected' => 'boolean',
        'rejected_at' => 'datetime',
        'commission_rate' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'provider_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'provider_id');
    }

    public function invoices()
    {
        return $this->hasMany(ProviderInvoice::class, 'provider_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'provider_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejector()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }
}

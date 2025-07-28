<?php

namespace App\Models;

use App\Models\ProviderProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @OA\Schema(
 *     schema="Promotion",
 *     required={"provider_id", "code", "name", "discount_type", "discount_value", "start_date", "end_date"},
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="provider_id", type="integer"),
 *     @OA\Property(property="code", type="string"),
 *     @OA\Property(property="name", type="string"),
 *     @OA\Property(property="description", type="string"),
 *     @OA\Property(property="discount_type", type="string", enum={"percentage", "fixed"}),
 *     @OA\Property(property="discount_value", type="number"),
 *     @OA\Property(property="min_order_amount", type="number"),
 *     @OA\Property(property="max_discount_amount", type="number"),
 *     @OA\Property(property="usage_limit", type="integer"),
 *     @OA\Property(property="used_count", type="integer"),
 *     @OA\Property(property="start_date", type="string", format="date"),
 *     @OA\Property(property="end_date", type="string", format="date"),
 *     @OA\Property(property="is_active", type="boolean"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider_id',
        'code',
        'name',
        'description',
        'discount_type',
        'discount_value',
        'min_order_amount',
        'max_discount_amount',
        'usage_limit',
        'used_count',
        'start_date',
        'end_date',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'discount_value' => 'float',
        'min_order_amount' => 'float',
        'max_discount_amount' => 'float',
        'start_date' => 'date',
        'end_date' => 'date'
    ];


    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;




/**
 * @OA\Schema(
 *     schema="Service",
 *     required={"provider_id", "category_id", "name", "price", "duration_minutes"},
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="provider_id", type="integer"),
 *     @OA\Property(property="category_id", type="integer"),
 *     @OA\Property(property="name", type="string"),
 *     @OA\Property(property="description", type="string"),
 *     @OA\Property(property="price", type="number", format="float"),
 *     @OA\Property(property="duration_minutes", type="integer"),
 *     @OA\Property(property="image_url", type="string"),
 *     @OA\Property(property="is_active", type="boolean"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class Service extends Model
{
    use HasFactory;
    protected $table = 'services';

    protected $fillable = [
        'provider_id',
        'category_id',
        'name',
        'description',
        'price',
        'duration_minutes',
        'image_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function favorites()
    {
        return $this->hasMany(FavoriteService::class);
    }
}

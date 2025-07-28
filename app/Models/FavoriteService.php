<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="FavoriteService",
 *     required={"client_id", "service_id"},
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="client_id", type="integer"),
 *     @OA\Property(property="service_id", type="integer"),
 *     @OA\Property(property="created_at", type="string", format="date-time")
 * )
 */
class FavoriteService extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'service_id'
    ];

    public $timestamps = false;
    
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}

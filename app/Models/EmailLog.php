<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="EmailLog",
 *     required={"recipient_email", "subject"},
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="template_id", type="integer"),
 *     @OA\Property(property="recipient_email", type="string"),
 *     @OA\Property(property="subject", type="string"),
 *     @OA\Property(property="status", type="string"),
 *     @OA\Property(property="error_message", type="string"),
 *     @OA\Property(property="sent_at", type="string", format="date-time"),
 *     @OA\Property(property="created_at", type="string", format="date-time")
 * )
 */
class EmailLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'template_id',
        'recipient_email',
        'subject',
        'status',
        'error_message',
        'sent_at'
    ];

    protected $casts = [
        'sent_at' => 'datetime'
    ];

    public function template()
    {
        return $this->belongsTo(EmailTemplate::class, 'template_id');
    }
}

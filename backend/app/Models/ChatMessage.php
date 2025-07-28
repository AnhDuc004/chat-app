<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="ChatMessage",
 *     required={"conversation_id", "sender_id", "message"},
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="conversation_id", type="integer"),
 *     @OA\Property(property="sender_id", type="integer"),
 *     @OA\Property(property="message", type="string"),
 *     @OA\Property(property="message_type", type="string"),
 *     @OA\Property(property="attachment_url", type="string"),
 *     @OA\Property(property="is_read", type="boolean"),
 *     @OA\Property(property="read_at", type="string", format="date-time"),
 *     @OA\Property(property="created_at", type="string", format="date-time")
 * )
 */
class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'sender_id',
        'receiver_id',
        'message',
        'message_type',
        'attachment_url',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function conversation()
    {
        return $this->belongsTo(ChatConversation::class, 'conversation_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}

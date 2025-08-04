<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'messages';

    protected $fillable = [
        'room_id',
        'user_id',
        'content',
        'type',
        'status',
        'metadata',
        'sent_at',
        'edited_at',
        'reply_to_id',
    ];

    protected $casts = [
        'metadata' => 'array',
        'sent_at' => 'datetime',
        'edited_at',
        'deleted_at',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replyTo()
    {
        return $this->belongsTo(Message::class, 'reply_to_id');
    }

    public function file()
    {
        return $this->hasMany(UploadedFile::class, 'message_id');
    }
}

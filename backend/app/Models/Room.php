<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $table = 'rooms';

    protected $fillable = [
        'name',
        'type',
        'description',
        'created_by',
        'last_message_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'room_user')
            ->withTimestamps()
            ->withPivot(['last_read_at', 'is_muted', 'is_hidden', 'is_left']);
    }

    public function roomUsers()
    {
        return $this->hasMany(RoomUser::class);
    }


    public function lastMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }
}

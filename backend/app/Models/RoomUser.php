<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomUser extends Model
{
    use HasFactory;

    protected $table = 'room_user';

    protected $fillable = [
        'room_id',
        'user_id',
        'added_by',
        'last_read_at',
        'is_muted',
        'is_hidden',
        'is_left',
    ];

    protected $casts = [
        'last_read_at' => 'datetime',
        'is_muted' => 'boolean',
        'is_hidden' => 'boolean',
        'is_left' => 'boolean',
    ];
}

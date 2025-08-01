<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class UserPresence extends Model
{
    use HasFactory;
    protected $table = 'user_presence';

    protected $fillable = [
        'user_id',
        'status',
        'custom_message',
        'last_seen'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

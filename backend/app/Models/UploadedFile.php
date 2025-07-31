<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadedFile extends Model
{
    protected $fillable = [
        'message_id',
        'type',
        'original_name',
        'path',
        'mime_type',
        'uploaded_by'
    ];
}

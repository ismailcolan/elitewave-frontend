<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatSubmission extends Model
{
    protected $fillable = ['client_token', 'type', 'status', 'result'];

    protected $casts = [
        'result' => 'array',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    use HasFactory;

    protected $fillable = [
        'model',
        'action',
        'data',
        'user_info',
        'user_id',
    ];

    protected $casts = [
        'data' => 'json'
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserScope extends Model
{
    use HasFactory;

    //public $timestamps = false;
    //protected $table = 'user_verification';
    //protected $primaryKey = 'verification_token';
    //protected $keyType = 'string';
    //public $incrementing = false;

    protected $fillable = [
        'scope_id',
        'user_id'
    ]; 
    
}

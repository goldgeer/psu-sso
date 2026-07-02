<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CenterStaff extends Model
{
    use HasFactory;

    //public $timestamps = false;
    //protected $table = 'user_verification';
    //protected $primaryKey = 'verification_token';
    //protected $keyType = 'string';
    //public $incrementing = false;

    protected $fillable = [];

    public function scope(): BelongsTo
    {
        return $this->belongsTo(Scope::class);
    }
}

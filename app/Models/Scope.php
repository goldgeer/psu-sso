<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scope extends Model
{
    use HasFactory;
    protected $fillable = ['name','description'];
    public $timestamps = false;

    public function users(){
        return $this->belongsToMany(User::class,'user_scopes');
    }
}

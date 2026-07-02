<?php

namespace App\Services\User\Factories;

use Illuminate\Support\Str;
use App\Models\User;

class GenerateUserResetPasswordFactory
{

    public function process(User $user)
    {
        $user->reset_password = Str::random(64);
        $user->save();
        return $user;
    }
}

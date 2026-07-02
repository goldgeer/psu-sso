<?php

namespace App\Services\User\Factories;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginFactory
{
    public function process(array $context): User
    {
        $attemp = Auth::attempt($context);
        throw_unless($attemp, ValidationException::withMessages([
            'email' => 'Invalid email',
            'password' => 'Invalid password',
        ]));
        return Auth::user();
    }
}

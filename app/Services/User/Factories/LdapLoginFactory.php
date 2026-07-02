<?php

namespace App\Services\User\Factories;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LdapLoginFactory
{
    protected string $lookup;
    protected string $source;
    protected string $guard;
    public function __construct(string $lookup = "userprincipalname", string $source = "email", string $guard = "ldap")
    {
        $this->lookup = $lookup;
        $this->source = $source;
        $this->guard = $guard;
    }

    public function process($context)
    {
        $attemp = Auth::guard($this->guard)->attempt([
            $this->lookup => $context[$this->source],
            'password' => $context['password'],
        ]);
        throw_unless($attemp, ValidationException::withMessages([
            $this->source => 'Invalid psu email',
            'password' => 'Invalid password',
        ]));
        return $context;
    }
}

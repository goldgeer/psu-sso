<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Contracts\Database\Eloquent\CastsInboundAttributes;

class PasswordCasting implements CastsInboundAttributes
{

    public function set($model, string $key, $value, array $attributes)
    {
        return bcrypt($value);
    }
}

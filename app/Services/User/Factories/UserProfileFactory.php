<?php

namespace App\Services\User\Factories;

use App\Models\User;

class UserProfileFactory
{
    public function process(User $user)
    {
        $profile = $user->toArray();
        $scopes = $user->scopes->pluck('name');
        
        if ($user->source == 'LDAP') {
            $scopes->push("psu-user");
        }
        $token = $user->createToken($user->email, $scopes->toArray());
        $profile['token'] = $token->accessToken;
        return $profile;
    }
}

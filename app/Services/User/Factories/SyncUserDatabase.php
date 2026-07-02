<?php

namespace App\Services\User\Factories;

use App\Models\User;
use LdapRecord\Models\ActiveDirectory\User as ActiveDirectoryUser;

class SyncUserDatabase
{
    public function process(array $context): User
    {
        $ldapUser = ActiveDirectoryUser::where('userprincipalname', '=', $context['email'])->firstOrFail();
        $name = explode(' ', $ldapUser->description[0]);
        $user = User::firstOrCreate([
            'email' => $context['email'],
        ], [
            'password' => $context['password'],
            'title' => $ldapUser->personaltitle[0],
            'first_name' => $name[0],
            'last_name' => $name[1],
            'profile' => "https://www.sci.psu.ac.th/staffpic/" . $ldapUser->cn[0] . ".webp",
        ]);
        return $user;
    }
}

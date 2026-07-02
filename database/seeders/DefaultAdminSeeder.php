<?php

namespace Database\Seeders;

use App\Models\Scope;
use App\Models\User;
use Illuminate\Database\Seeder;

class DefaultAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::query()->firstOrCreate(
            ['email' => 'admin@thida.io'],          // lookup key
            [                                           // attributes to set if new
                'password'         => '1q2w3e4r',
                'title'            => 'Mr.',
                'first_name'       => 'Admin',
                'last_name'        => 'User',
                'profile'          => null,
                'phone'            => null,
            ]
        );
        $scope = Scope::where('name', 'center-admin')->firstOrFail();
        $user->userScopes()->updateOrCreate([
            'scope_id' => $scope->id
        ]);
    }
}

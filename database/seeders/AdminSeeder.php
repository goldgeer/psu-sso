<?php

namespace Database\Seeders;

use App\Models\Scope;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::updateOrCreate(
            ['email' => 'admin@thida.io'],
            [
                'password' => '1q2w3e4r',
                'title' => 'mr.',
                'first_name' => 'ginoford',
                'last_name' => '',
                'phone' => '',
                'profile' => '',
            ]
        );

        $scopes = Scope::whereIn('name', ['center-admin'])->get();
        $scopes->each(function (Scope $scope) use ($user) {
            $user->userScopes()->updateOrCreate([
                'scope_id' => $scope->id
            ], []);
        });
    }
}

<?php

namespace Database\Seeders;

use App\Models\Scope;
use Illuminate\Database\Seeder;

class DefaultScopeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Scope::query()->updateOrCreate(
            ['id'=> 1],
            [
                'name'=>'management-admin',
                'description'=>'center-admin',
            ]
        );
        
    }
}

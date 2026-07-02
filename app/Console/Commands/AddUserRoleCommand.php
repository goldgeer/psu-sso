<?php

namespace App\Console\Commands;

use App\Models\Scope;
use App\Models\User;
use Illuminate\Console\Command;

class AddUserRoleCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:role   {user_id} {role_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'user:role   {user_id} {role_id}';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $user = User::query()->findOrFail($this->argument('user_id'));
        $scope = Scope::query()->findOrFail($this->argument('role_id'));
        $user->userScopes()->updateOrCreate([
            'scope_id' => $scope->id,
        ]);
        return 0;
    }
}

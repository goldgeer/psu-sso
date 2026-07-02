<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AppInstallCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        // 1. Fresh migration
        $this->info('Running: php artisan migrate:fresh...');
        $this->call('migrate:fresh', ['--force' => true]);

        // 2. Install Passport
        $this->info('Running: php artisan passport:install...');
        $this->call('passport:install',['--force' => true]);

        // 3. Create storage symlink
        $this->info('Running: php artisan storage:link...');
        $this->call('storage:link');

        // 4. Seed database
        $this->info('Running: php artisan db:seed...');
        $this->call('db:seed');

        $this->info('All tasks completed successfully.');

        return 0;
    }
}

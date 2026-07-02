<?php

namespace App\Console\Commands;

use App\Domains\Center\Models\Camp;
use App\Domains\Center\Models\Participant;
use Illuminate\Console\Command;

class ClearCampDataCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'camp:clear  {campId}';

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
        $participants = Participant::whereRelation('campCenter','camp_id','=',$this->argument('campId'))->with(['user'])->get();
        $participants->each(function($participant){
            $participant->user()->delete();
            $participant->delete();
        });
        return 0;
    }
}

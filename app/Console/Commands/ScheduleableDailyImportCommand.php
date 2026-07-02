<?php

namespace App\Console\Commands;

use App\Domains\Management\Models\RoomSchedule;
use App\Domains\Management\Models\SmartDevice;
use App\Domains\Management\Services\Schedule\Factory\ScheduleImportFactory;
use Illuminate\Console\Command;

class ScheduleableDailyImportCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scheduleable:daily';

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
        $dateFocus = now();
        $smartDevices = SmartDevice::query()
            ->enable()
            ->with([
                'scheduleables.scheduleable.schedules' => fn($query) =>$query->date($dateFocus)
            ])
            ->get();

        $smartDevices->each(function (SmartDevice $smartDevice) {
            $smartDevice->scheduleables->each(function ($scheduleable) use ($smartDevice) {
                $scheduleable->scheduleable->schedules->each(function ($schedule) use ($smartDevice) {
                    $importor = ScheduleImportFactory::getFactory($schedule); // factory methode pattern base on $schedule class  each class has difference format
                    $importor->importTo($smartDevice);
                });
            });
        });

        return 0;
    }
}

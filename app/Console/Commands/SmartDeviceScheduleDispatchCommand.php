<?php

namespace App\Console\Commands;

use App\Domains\Management\Models\Schedule;
use App\Domains\Management\Models\SmartDevice;
use Illuminate\Console\Command;
use PhpMqtt\Client\Facades\MQTT;

class SmartDeviceScheduleDispatchCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'smart-device:schedule';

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
        $mqtt = MQTT::connection();
        $smartDevices = SmartDevice::query()->enable()->get();
        $smartDevices->load(['schedules' => fn($schedule) => $schedule->enable()->wait()->time(now())->with(['smartDevice.microController'])]);
        $smartDevices->each(function (SmartDevice $smartDevice) use ($mqtt) {
            $smartDevice->schedules->each(function (Schedule $schedule) use ($mqtt) {
                info("RUN SCHEDULE : " . $schedule->smartDevice->microController->name );
                $mqtt->publish($schedule->smartDevice->microController->name, $schedule->state);
                echo "RUN SCHEDULE : " . $schedule->smartDevice->microController->name;
                $schedule->running_status = 200;
                $schedule->save();
            });
        });

        return 0;
    }
}

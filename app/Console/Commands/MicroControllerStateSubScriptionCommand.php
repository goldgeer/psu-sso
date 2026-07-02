<?php

namespace App\Console\Commands;

use App\Domains\Management\Events\MicroControllerStateEvent;
use App\Domains\Management\Models\MicroController;
use App\Events\TestEvent;
use App\Jobs\TestJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use PhpMqtt\Client\Facades\MQTT;

use function Safe\json_decode;
use function Safe\json_encode;

class MicroControllerStateSubScriptionCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'micro-controller:listen';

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
        $mqtt->subscribe('microcontroller/state', function ($state, $data) {
            echo "Start subscription : \n";
            $input = json_decode($data, true);
            $validator = Validator::make($input, [
                'name' => 'required',
                'state' => 'required',
            ]);
            if (!$validator->fails()) {
                echo "Subscription success : name : " . $input['name'] . " state : " . $input['state'] . " \n";
                event(new MicroControllerStateEvent($input['name'], $input['state'])); // No fire when enable $mqtt->loop(true);
            } else {
                echo "subscription state: validate fails \n";
            }
        });
        $mqtt->loop();
        return 0;
    }
}

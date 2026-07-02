<?php

namespace App\Console\Commands;

use App\Domains\Management\Events\MicroControllerStateEvent;
use App\Domains\Management\Events\MicroControllerUpdateEvent;
use App\Domains\Management\Models\MicroController;
use App\Domains\Management\Models\Schedule;
use App\Domains\Partner\Models\ParticipantTypeEvent;
use App\Events\ShopOpenEvent;
use App\Events\ShoppingPrivateEvent;
use App\Events\TestEvent;
use App\Events\TestWebSocketEvent;
use App\Jobs\TestJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use PhpMqtt\Client\Facades\MQTT;
use PhpMqtt\Client\MqttClient;

class TestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:test';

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

        $dd = now();
        $dd->addMinutes(5);
      dd($dd->toDateTimeString());

        return 0;
    }
}

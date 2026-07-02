<?php

namespace App\Core\v1\PsuQRCodePayment\src\Factory;

use App\Core\v1\PsuQRCodePayment\Contracts\IClient;
use App\Core\v1\PsuQRCodePayment\src\URMOClient;

class ClientFactory implements IClient
{
    protected static ?URMOClient $client = null;
    public function __construct()
    {
        if (!self::$client) {
            self::$client = new URMOClient(env("URMO_HOST"));
        }
    }

    public function create(): URMOClient
    {
        return self::$client;
    }
}
